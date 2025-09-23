import { showAsyncNotification, showConfirmationModal, loadForm, hideModal, showModal } from './ui-helpers.js';

document.addEventListener('DOMContentLoaded', function () {
    const modalContent = document.getElementById('form-modal-content');
    let originalFormData = {};

    // General event listeners for add, edit, delete
    document.getElementById('add-course-button')?.addEventListener('click', () => {
        loadForm('/courses/create', () => attachFormListeners(modalContent));
    });

    document.body.addEventListener('click', function(event) {
        const editButton = event.target.closest('.edit-course-button');
        if (editButton) {
            loadForm(`/courses/${editButton.dataset.courseId}/edit`, () => attachFormListeners(modalContent));
        }

        const deleteButton = event.target.closest('.delete-course-button');
        if (deleteButton) {
            const courseId = deleteButton.dataset.courseId;
            // Note: This part will only work on the index page where the row exists.
            // For the show page, a different confirmation approach would be needed if delete were present there.
            const row = document.getElementById(`course-row-${courseId}`);
            const courseName = row ? row.querySelector('.course-name').textContent.trim() : deleteButton.dataset.courseName;
            const credits = row ? row.querySelector('.course-credits').textContent.trim() : '';

            const bodyHtml = `
                <p class="mb-4">Anda akan menghapus data berikut secara permanen:</p>
                <table class="w-full text-sm text-left table-fixed">
                    <tbody>
                        <tr>
                            <td class="font-semibold py-1 pr-4">Nama Course</td>
                            <td class="py-1">${courseName}</td>
                        </tr>
                        ${credits ? `<tr><td class="font-semibold py-1 pr-4">SKS</td><td class="py-1">${credits}</td></tr>` : ''}
                    </tbody>
                </table>
            `;

            showConfirmationModal({
                title: 'Konfirmasi Hapus Course',
                bodyHtml: bodyHtml,
                onConfirm: () => deleteCourse(courseId)
            });
        }
    });

    // Logic specific to the index page (table)
    const coursesTableBody = document.getElementById('courses-table-body');
    if (coursesTableBody) {
        const searchInput = document.getElementById('course-search-input');
        let allCourses = [];

        try {
            allCourses = JSON.parse(coursesTableBody.dataset.courses);
        } catch (e) {
            console.error("Failed to parse courses data:", e);
            coursesTableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-red-500">Error loading course data.</td></tr>';
            return; // Stop execution for table logic if data is invalid
        }

        const renderCourses = (coursesToRender) => {
            coursesTableBody.innerHTML = ''; // Clear existing rows
            if (coursesToRender.length === 0) {
                coursesTableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>';
                return;
            }
            coursesToRender.forEach(course => {
                coursesTableBody.insertAdjacentHTML('beforeend', createCourseRow(course));
            });
        };

        searchInput?.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            if (!searchTerm) {
                renderCourses(allCourses);
                return;
            }

            const filteredCourses = allCourses.filter(course => {
                const nameMatch = course.course_name.toLowerCase().includes(searchTerm);
                const creditsMatch = String(course.credits).includes(searchTerm);
                return nameMatch || creditsMatch;
            });

            renderCourses(filteredCourses);
        });
    }

    function attachFormListeners(modalContent) {
        const form = modalContent.querySelector('#course-form');
        if (form) {
            originalFormData = Object.fromEntries(new FormData(form).entries());
            form.addEventListener('submit', handleFormSubmit);
        }
        modalContent.querySelector('#cancel-button')?.addEventListener('click', hideModal);
    }

    function handleFormSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const currentFormData = Object.fromEntries(new FormData(form).entries());
        const method = currentFormData._method || 'POST';

        let bodyHtml = '';
        let title = '';

        if (method === 'PUT') {
            title = 'Konfirmasi Perubahan Data';
            let tableRows = '';
            let hasChanges = false;

            for (const key in originalFormData) {
                if (key.startsWith('_')) continue;
                const fieldName = key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ');
                const oldValue = originalFormData[key];
                const newValue = currentFormData[key];

                if (oldValue !== newValue) {
                    hasChanges = true;
                    tableRows += `
                        <tr>
                            <td class="font-semibold py-1 pr-4">${fieldName}</td>
                            <td class="py-1 update-old-data">${oldValue}</td>
                            <td class="py-1 update-new-data">${newValue}</td>
                        </tr>
                    `;
                } else {
                    tableRows += `
                        <tr>
                            <td class="font-semibold py-1 pr-4">${fieldName}</td>
                            <td class="py-1">${oldValue}</td>
                            <td class="py-1 text-gray-400 italic">- no change -</td>
                        </tr>
                    `;
                }
            }

            if (!hasChanges) {
                showAsyncNotification('Tidak ada perubahan terdeteksi.', 'error');
                return;
            }

            bodyHtml = `
                <p class="mb-4">Mohon konfirmasi perubahan data berikut:</p>
                <table class="w-full text-sm text-left table-fixed">
                    <thead>
                        <tr class="border-b dark:border-gray-600">
                            <th class="py-2 pr-4">Atribut</th>
                            <th class="py-2 pr-4">Nilai Lama</th>
                            <th class="py-2">Nilai Baru</th>
                        </tr>
                    </thead>
                    <tbody>${tableRows}</tbody>
                </table>
            `;

        } else { // POST
            title = 'Konfirmasi Penambahan Course';
            bodyHtml = `
                <p class="mb-4">Anda akan menambahkan course baru dengan detail berikut:</p>
                <table class="w-full text-sm text-left table-fixed">
                    <tbody>
                        <tr>
                            <td class="font-semibold py-1 pr-4">Nama Course</td>
                            <td class="py-1">${currentFormData.course_name}</td>
                        </tr>
                        <tr>
                            <td class="font-semibold py-1 pr-4">SKS</td>
                            <td class="py-1">${currentFormData.credits}</td>
                        </tr>
                    </tbody>
                </table>
            `;
        }

        hideModal(); // Hide the form modal

        showConfirmationModal({
            title: title,
            bodyHtml: bodyHtml,
            onConfirm: () => proceedWithSubmit(form, method),
            onCancel: () => showModal() // Show the form modal again
        });
    }

    async function proceedWithSubmit(form, method) {
        const formData = new FormData(form);
        const url = form.action;

        try {
            const response = await fetch(url, {
                method: 'POST', // Always POST, with _method for PUT/PATCH
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422) {
                    displayValidationErrors(result.errors);
                } else {
                    throw new Error(result.message || 'An error occurred.');
                }
                return;
            }

            hideModal();
            showAsyncNotification(result.success);
            if (method === 'POST') {
                addCourseToTable(result.course);
            } else {
                if (document.getElementById('courses-table-body')) {
                    updateCourseInTable(result.course);
                } else if (document.getElementById('course-show-name')) {
                    updateCourseOnShowPage(result.course);
                }
            }

        } catch (error) {
            showAsyncNotification(error.message, 'error');
        }
    }

    function updateCourseOnShowPage(course) {
        document.getElementById('course-show-name').textContent = course.course_name;
        document.getElementById('course-show-name-p').textContent = course.course_name;
        document.getElementById('course-show-credits').textContent = course.credits;
    }


    function displayValidationErrors(errors) {
        document.querySelectorAll('[id$=_error]').forEach(span => span.textContent = '');
        for (const field in errors) {
            const errorElement = document.getElementById(`${field}_error`);
            if (errorElement) {
                errorElement.textContent = errors[field][0];
            }
        }
    }

    function addCourseToTable(course) {
        const newRow = createCourseRow(course);
        document.getElementById('courses-table-body').insertAdjacentHTML('beforeend', newRow);
        document.getElementById('no-courses-row')?.remove();
    }

    function updateCourseInTable(course) {
        const row = document.getElementById(`course-row-${course.course_id}`);
        if (row) {
            row.querySelector('.course-name').textContent = course.course_name;
            row.querySelector('.course-credits').textContent = course.credits;
            row.querySelector('.delete-course-button').dataset.courseName = course.course_name;
        }
    }

    async function deleteCourse(courseId) {
        try {
            const response = await fetch(`/courses/${courseId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'Failed to delete.');

            showAsyncNotification(result.success);
            document.getElementById(`course-row-${courseId}`)?.remove();

            if (document.getElementById('courses-table-body').children.length === 0) {
                document.getElementById('courses-table-body').innerHTML = '<tr id="no-courses-row"><td colspan="4" class="px-6 py-4 text-center">Tidak ada data mata kuliah.</td></tr>';
            }

        } catch (error) {
            showAsyncNotification(error.message, 'error');
        }
    }

    function createCourseRow(course) {
        return `
            <tr id="course-row-${course.course_id}" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th scope="row" class="course-name px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-left">${course.course_name}</th>
                <td class="course-credits px-6 py-4 text-center">${course.credits}</td>
                <td class="course-students px-6 py-4 text-center">${course.takes_count} Mahasiswa</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center space-x-2">
                        <a href="/courses/${course.course_id}">
                            <button class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">Lihat</button>
                        </a>
                        <button class="edit-course-button inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150" data-course-id="${course.course_id}">Ubah</button>
                        <button class="delete-course-button inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150" data-course-id="${course.course_id}" data-course-name="${course.course_name}">Hapus</button>
                    </div>
                </td>
            </tr>
        `;
    }
});