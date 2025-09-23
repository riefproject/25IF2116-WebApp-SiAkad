import { showAsyncNotification, showConfirmationModal, loadForm, hideModal } from './ui-helpers.js';

document.addEventListener('DOMContentLoaded', function () {
    const modalContent = document.getElementById('form-modal-content');
    let originalFormData = {};

    // General event listeners for add, edit, delete
    document.getElementById('add-student-button')?.addEventListener('click', () => {
        loadForm('/students/create', () => attachFormListeners(modalContent));
    });

    document.body.addEventListener('click', function(event) {
        const editButton = event.target.closest('.edit-student-button');
        if (editButton) {
            loadForm(`/students/${editButton.dataset.studentId}/edit`, () => attachFormListeners(modalContent));
        }

        const deleteButton = event.target.closest('.delete-student-button');
        if (deleteButton) {
            const studentId = deleteButton.dataset.studentId;
            const row = document.getElementById(`student-row-${studentId}`);
            const nim = row ? row.querySelector('.student-nim').textContent.trim() : '';
            const fullName = row ? row.querySelector('.student-full_name').textContent.trim() : deleteButton.dataset.studentName;
            const email = row ? row.querySelector('.student-email').textContent.trim() : '';

            const bodyHtml = `
                <p class="mb-4">Anda akan menghapus data mahasiswa berikut secara permanen:</p>
                <table class="w-full text-sm text-left table-fixed">
                    <tbody>
                        <tr><td class="font-semibold py-1 pr-4">NIM</td><td class="py-1">${nim}</td></tr>
                        <tr><td class="font-semibold py-1 pr-4">Nama Lengkap</td><td class="py-1">${fullName}</td></tr>
                        <tr><td class="font-semibold py-1 pr-4">Email</td><td class="py-1">${email}</td></tr>
                    </tbody>
                </table>
                <p class="text-sm text-yellow-500 mt-4">Aksi ini juga akan menghapus user login yang bersangkutan.</p>
            `;

            showConfirmationModal({
                title: 'Konfirmasi Hapus Mahasiswa',
                bodyHtml: bodyHtml,
                onConfirm: () => deleteStudent(studentId)
            });
        }
    });

    // Logic specific to the index page (table)
    const studentsTableBody = document.getElementById('students-table-body');
    if (studentsTableBody) {
        const searchInput = document.getElementById('student-search-input');
        let allStudents = [];

        try {
            allStudents = JSON.parse(studentsTableBody.dataset.students);
        } catch (e) {
            console.error("Failed to parse students data:", e);
            studentsTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-red-500">Error loading student data.</td></tr>';
            return; // Stop execution if data is invalid
        }

        const renderStudents = (studentsToRender) => {
            studentsTableBody.innerHTML = ''; // Clear existing rows
            if (studentsToRender.length === 0) {
                studentsTableBody.innerHTML = '<tr><td colspan="6" class="text-center py-4">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>';
                return;
            }
            studentsToRender.forEach(student => {
                studentsTableBody.insertAdjacentHTML('beforeend', createStudentRow(student));
            });
        };

        searchInput?.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            if (!searchTerm) {
                renderStudents(allStudents);
                return;
            }

            const filteredStudents = allStudents.filter(student => {
                const nimMatch = student.user.name.toLowerCase().includes(searchTerm);
                const nameMatch = student.user.full_name.toLowerCase().includes(searchTerm);
                const emailMatch = student.user.email.toLowerCase().includes(searchTerm);
                const yearMatch = String(student.entry_year).includes(searchTerm);
                return nimMatch || nameMatch || emailMatch || yearMatch;
            });

            renderStudents(filteredStudents);
        });
    }

    function attachFormListeners() {
        const form = modalContent.querySelector('#student-form');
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

        const fieldLabels = {
            'name': 'NIM',
            'full_name': 'Nama Lengkap',
            'email': 'Email',
            'entry_year': 'Tahun Masuk'
        };

        if (method === 'PUT') {
            title = 'Konfirmasi Perubahan Data Mahasiswa';
            let tableRows = '';
            let hasChanges = false;

            for (const key in originalFormData) {
                if (key.startsWith('_') || key.includes('password')) continue;
                
                const fieldName = fieldLabels[key] || key;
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
            title = 'Konfirmasi Penambahan Mahasiswa';
            bodyHtml = `
                <p class="mb-4">Anda akan menambahkan mahasiswa baru dengan detail berikut:</p>
                <table class="w-full text-sm text-left table-fixed">
                    <tbody>
                        <tr><td class="font-semibold py-1 pr-4">NIM</td><td class="py-1">${currentFormData.name}</td></tr>
                        <tr><td class="font-semibold py-1 pr-4">Nama Lengkap</td><td class="py-1">${currentFormData.full_name}</td></tr>
                        <tr><td class="font-semibold py-1 pr-4">Email</td><td class="py-1">${currentFormData.email}</td></tr>
                        <tr><td class="font-semibold py-1 pr-4">Tahun Masuk</td><td class="py-1">${currentFormData.entry_year}</td></tr>
                    </tbody>
                </table>
            `;
        }

        showConfirmationModal({
            title: title,
            bodyHtml: bodyHtml,
            onConfirm: () => proceedWithSubmit(form, method)
        });
    }

    async function proceedWithSubmit(form, method) {
        const formData = new FormData(form);
        const url = form.action;

        try {
            const response = await fetch(url, {
                method: 'POST',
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
                addStudentToTable(result.student);
            } else {
                if (document.getElementById('students-table-body')) {
                    showAsyncNotification('Updating table...', 'success');
                    updateStudentInTable(result.student);
                } else if (document.getElementById('student-show-full-name-header-name')) {
                    showAsyncNotification('Updating show page...', 'success');
                    updateStudentOnShowPage(result.student);
                } else {
                    showAsyncNotification('Could not find update target.', 'error');
                }
            }

        } catch (error) {
            showAsyncNotification(error.message, 'error');
        }
    }

    function updateStudentOnShowPage(student) {
        document.getElementById('student-show-full-name-header-name').textContent = student.user.full_name;
        document.getElementById('student-show-nim-header').textContent = student.user.name;
        document.getElementById('student-show-nim').textContent = student.user.name;
        document.getElementById('student-show-full-name').textContent = student.user.full_name;
        document.getElementById('student-show-email').textContent = student.user.email;
        document.getElementById('student-show-entry-year').textContent = student.entry_year;
    }


    function displayValidationErrors(errors) {
        document.querySelectorAll('span[id$="_error"]').forEach(span => span.textContent = '');
        for (const field in errors) {
            const errorElement = document.getElementById(`${field}_error`);
            if (errorElement) {
                errorElement.textContent = errors[field][0];
            }
        }
    }

    function addStudentToTable(student) {
        const newRow = createStudentRow(student);
        document.getElementById('students-table-body').insertAdjacentHTML('beforeend', newRow);
        document.getElementById('no-students-row')?.remove();
    }

    function updateStudentInTable(student) {
        const row = document.getElementById(`student-row-${student.student_id}`);
        if (row) {
            row.querySelector('.student-nim').textContent = student.user.name;
            row.querySelector('.student-full_name').textContent = student.user.full_name;
            row.querySelector('.student-email').textContent = student.user.email;
            row.querySelector('.student-entry_year').textContent = student.entry_year;
            row.querySelector('.delete-student-button').dataset.studentName = student.user.full_name;
        }
    }

    async function deleteStudent(studentId) {
        try {
            const response = await fetch(`/students/${studentId}`, {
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
            document.getElementById(`student-row-${studentId}`)?.remove();

            if (document.getElementById('students-table-body').children.length === 0) {
                document.getElementById('students-table-body').innerHTML = '<tr id="no-students-row"><td colspan="6" class="px-6 py-4 text-center">Tidak ada data mahasiswa.</td></tr>';
            }

        } catch (error) {
            showAsyncNotification(error.message, 'error');
        }
    }

    function createStudentRow(student) {
        return `
            <tr id="student-row-${student.student_id}" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                <th scope="row" class="student-nim px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white text-center">${student.user.name}</th>
                <td class="student-full_name px-6 py-4 text-left">${student.user.full_name}</td>
                <td class="student-email px-6 py-4 text-center">${student.user.email}</td>
                <td class="student-entry_year px-6 py-4 text-center">${student.entry_year}</td>
                <td class="student-courses px-6 py-4 text-center">${student.takes_count} Mata Kuliah</td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center space-x-2">
                        <a href="/students/${student.student_id}">
                            <button class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">Lihat</button>
                        </a>
                        <button class="edit-student-button inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150" data-student-id="${student.student_id}">Ubah</button>
                        <button class="delete-student-button inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150" data-student-id="${student.student_id}" data-student-name="${student.user.full_name}">Hapus</button>
                    </div>
                </td>
            </tr>
        `;
    }
});