document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('enrollment-modal-content');
    if (!modal) return;

    let context = ''; // 'courses' or 'students'
    let contextId = null;

    const title = document.getElementById('enrollment-modal-title');
    const availableList = document.getElementById('available-list');
    const enrolledList = document.getElementById('enrolled-list');
    const availableTitle = document.getElementById('available-list-title');
    const enrolledTitle = document.getElementById('enrolled-list-title');
    const searchInput = document.getElementById('available-search');
    const notification = document.getElementById('enrollment-notification');
    const availableHeader = document.getElementById('available-list-header');
    const enrolledHeader = document.getElementById('enrolled-list-header');
    const enrollBtn = document.getElementById('enroll-selected-button');
    const unenrollBtn = document.getElementById('unenroll-selected-button');

    // --- Utility Functions ---
    const showNotification = (message, isSuccess) => {
        notification.textContent = message;
        notification.className = `my-4 px-4 py-2 rounded-md text-sm ${isSuccess ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700'}`;
        notification.classList.remove('hidden');
        setTimeout(() => notification.classList.add('hidden'), 3000);
    };

    const getCsrfToken = () => document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const createListItem = (item) => {
        const isStudentContext = context === 'courses';
        const itemName = isStudentContext ? item.user.full_name : item.course_name;
        const itemDetail = isStudentContext ? item.user.name : `${item.credits} SKS`;
        const itemId = isStudentContext ? item.student_id : item.course_id;

        const tr = document.createElement('tr');
        tr.className = 'dark:bg-gray-800/50 dark:hover:bg-gray-700/60';
        tr.dataset.id = itemId;
        tr.dataset.name = itemName.toLowerCase();
        tr.dataset.itemData = JSON.stringify(item);

        tr.innerHTML = `
            <td class="px-4 py-3 w-4">
                <input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </td>
            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">
                <div class="truncate" title="${itemName}">${itemName}</div>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">${itemDetail}</td>
        `;
        return tr;
    };

    const setColumnHeaders = (col1, col2, headerElement, listElement, buttonElement) => {
        const headerRow = document.createElement('tr');
        headerRow.innerHTML = `
            <th class="px-4 py-3 w-4">
                <input type="checkbox" title="Select All" class="select-all h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </th>
            <th class="px-4 py-3 text-left font-semibold text-white">${col1}</th>
            <th class="px-4 py-3 text-left font-semibold text-white">${col2}</th>
        `;
        headerElement.innerHTML = '';
        headerElement.appendChild(headerRow);

        // "Select All" checkbox logic
        headerElement.querySelector('.select-all').addEventListener('change', (e) => {
            listElement.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            updateButtonState(listElement, buttonElement);
        });
    };

    const updateButtonState = (list, button) => {
        const anyChecked = list.querySelector('input[type="checkbox"]:checked');
        button.disabled = !anyChecked;
    };

    // --- API Call Functions ---
    const enrollSelectedItems = async () => {
        const selectedItems = Array.from(availableList.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.closest('[data-id]'));
        if (selectedItems.length === 0) return;

        const isStudentContext = context === 'courses';
        const itemIds = selectedItems.map(item => item.dataset.id);
        const url = isStudentContext ? `/api/courses/${contextId}/enrollments` : `/api/students/${contextId}/enrollments`;
        const bodyKey = isStudentContext ? 'student_ids' : 'course_ids';

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json' },
                body: JSON.stringify({ [bodyKey]: itemIds }),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Enrollment failed.');

            data.items.forEach(item => {
                const li = availableList.querySelector(`[data-id='${isStudentContext ? item.student_id : item.course_id}']`);
                if (li) {
                    li.remove();
                    enrolledList.appendChild(createListItem(item));
                }
            });

            showNotification(data.message, true);
            updateButtonState(availableList, enrollBtn);
            updateButtonState(enrolledList, unenrollBtn);
        } catch (error) {
            showNotification(error.message, false);
        }
    };

    const unenrollSelectedItems = async () => {
        const selectedItems = Array.from(enrolledList.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.closest('[data-id]'));
        if (selectedItems.length === 0) return;

        const itemIds = selectedItems.map(item => item.dataset.id);

        try {
            const response = await fetch(`/api/enrollments/bulk-unenroll`, {
                method: 'POST', // Using POST for bulk delete to include a body
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json' },
                body: JSON.stringify({ context, context_id: contextId, item_ids: itemIds }),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Unenrollment failed.');

            selectedItems.forEach(li => {
                li.remove();
                const itemData = JSON.parse(li.dataset.itemData);
                availableList.appendChild(createListItem(itemData));
            });

            showNotification(data.message, true);
            updateButtonState(availableList, enrollBtn);
            updateButtonState(enrolledList, unenrollBtn);
        } catch (error) {
            showNotification(error.message, false);
        }
    };

    // --- Modal Population ---
    const populateLists = (data) => {
        availableList.innerHTML = '';
        enrolledList.innerHTML = '';
        data.available.forEach(item => availableList.appendChild(createListItem(item)));
        data.enrolled.forEach(item => enrolledList.appendChild(createListItem(item)));
        updateButtonState(availableList, enrollBtn);
        updateButtonState(enrolledList, unenrollBtn);
    };

    // --- Event Listeners ---
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        availableList.childNodes.forEach(child => {
            if (child.nodeType === Node.ELEMENT_NODE) {
                const name = child.dataset.name || '';
                child.style.display = name.includes(searchTerm) ? 'flex' : 'none';
            }
        });
    });

    availableList.addEventListener('change', (e) => {
        if (e.target.type === 'checkbox') {
            updateButtonState(availableList, enrollBtn);
        }
    });

    enrolledList.addEventListener('change', (e) => {
        if (e.target.type === 'checkbox') {
            updateButtonState(enrolledList, unenrollBtn);
        }
    });

    enrollBtn.addEventListener('click', enrollSelectedItems);
    unenrollBtn.addEventListener('click', unenrollSelectedItems);

    document.body.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-modal-trigger="enrollment"]');
        if (!button) return;

        context = button.dataset.context;
        contextId = button.dataset.id;
        const contextName = button.dataset.name;

        availableList.innerHTML = '<p class="text-gray-400 p-4">Loading...</p>';
        enrolledList.innerHTML = '<p class="text-gray-400 p-4">Loading...</p>';
        searchInput.value = '';
        enrollBtn.disabled = true;
        unenrollBtn.disabled = true;

        if (context === 'courses') {
            title.textContent = `Manage Enrollment for ${contextName}`;
            availableTitle.textContent = 'Available Students';
            enrolledTitle.textContent = 'Enrolled Students';
            setColumnHeaders('Student Name', 'NIM', availableHeader, availableList, enrollBtn);
            setColumnHeaders('Student Name', 'NIM', enrolledHeader, enrolledList, unenrollBtn);
        } else {
            title.textContent = `Manage Courses for ${contextName}`;
            availableTitle.textContent = 'Available Courses';
            enrolledTitle.textContent = 'Enrolled Courses';
            setColumnHeaders('Course Name', 'SKS', availableHeader, availableList, enrollBtn);
            setColumnHeaders('Course Name', 'SKS', enrolledHeader, enrolledList, unenrollBtn);
        }

        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'enrollment-modal' }));

        try {
            const response = await fetch(`/api/${context}/${contextId}/enrollments`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error('Failed to load enrollment data.');
            const data = await response.json();
            populateLists(data);
        } catch (error) {
            availableList.innerHTML = `<p class="text-red-500 p-4">${error.message}</p>`;
            enrolledList.innerHTML = '';
        }
    });
});
