document.addEventListener('DOMContentLoaded', function () {
    const notificationArea = document.getElementById('enrollment-notifications');
    const bulkEnrollButton = document.getElementById('bulk-enroll-button');
    const selectAllCoursesCheckbox = document.getElementById('select-all-courses');
    const courseCheckboxes = document.querySelectorAll('.course-checkbox');

    const showNotification = (message, isSuccess) => {
        const notificationId = `notif-${Date.now()}`;
        const bgColor = isSuccess ? 'bg-blue-500' : 'bg-red-500';
        const notification = `
            <div id="${notificationId}" class="max-w-sm w-full ${bgColor} text-white rounded-lg shadow-lg p-4 transition-opacity duration-300 ease-in-out" role="alert">
                <p class="font-bold">${isSuccess ? 'Info' : 'Error'}</p>
                <p class="text-sm">${message}</p>
            </div>
        `;
        notificationArea.insertAdjacentHTML('beforeend', notification);

        const notificationElement = document.getElementById(notificationId);
        setTimeout(() => {
            if (notificationElement) {
                notificationElement.style.opacity = '0';
                setTimeout(() => notificationElement.remove(), 300);
            }
        }, 3000);
    };

    // Select All / Deselect All functionality
    if (selectAllCoursesCheckbox) {
        selectAllCoursesCheckbox.addEventListener('change', function () {
            courseCheckboxes.forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = this.checked;
                }
            });
        });
    }

    // Bulk Enroll functionality
    if (bulkEnrollButton) {
        bulkEnrollButton.addEventListener('click', function (event) {
            event.preventDefault();

            const selectedCourseIds = Array.from(courseCheckboxes)
                .filter(checkbox => checkbox.checked && !checkbox.disabled)
                .map(checkbox => checkbox.value);

            if (selectedCourseIds.length === 0) {
                showNotification('Please select at least one course to enroll.', false);
                return;
            }

            const originalButtonText = bulkEnrollButton.innerHTML;
            const studentId = window.STUDENT_ID;

            if (!studentId) {
                showNotification('Cannot enroll: Student not identified.', false);
                return;
            }

            bulkEnrollButton.disabled = true;
            bulkEnrollButton.innerHTML = 'Enrolling...';
            bulkEnrollButton.classList.add('bg-gray-500', 'cursor-not-allowed');
            bulkEnrollButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-500');

            // Disable selected checkboxes during enrollment
            courseCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    checkbox.disabled = true;
                }
            });

            fetch(`/api/students/${studentId}/enrollments`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    course_ids: selectedCourseIds
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                showNotification(data.message || `Successfully enrolled in ${selectedCourseIds.length} course(s)!`, true);

                selectedCourseIds.forEach(courseId => {
                    const courseRow = document.getElementById(`course-row-${courseId}`);
                    if (courseRow) {
                        const checkboxCell = courseRow.querySelector('td:first-child');
                        const statusCell = courseRow.querySelector('.status-cell');

                        if (checkboxCell) {
                            checkboxCell.innerHTML = ''; // Remove checkbox
                        }
                        if (statusCell) {
                            statusCell.innerHTML = `
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Enrolled
                                </span>
                            `;
                        }
                    }
                });

                // Reset select all checkbox
                if (selectAllCoursesCheckbox) {
                    selectAllCoursesCheckbox.checked = false;
                }
            })
            .catch(error => {
                const errorMessage = error?.message || 'An unexpected error occurred during enrollment.';
                showNotification(errorMessage, false);
                console.error('Bulk Enrollment Error:', error);

                // Re-enable only the checkboxes that were selected and failed
                courseCheckboxes.forEach(checkbox => {
                    if (selectedCourseIds.includes(checkbox.value)) {
                        checkbox.disabled = false;
                        checkbox.checked = false; // Uncheck them as well
                    }
                });
            })
            .finally(() => {
                bulkEnrollButton.disabled = false;
                bulkEnrollButton.innerHTML = originalButtonText;
                bulkEnrollButton.classList.remove('bg-gray-500', 'cursor-not-allowed');
                bulkEnrollButton.classList.add('bg-indigo-600', 'hover:bg-indigo-500');
            });
        });
    }
});