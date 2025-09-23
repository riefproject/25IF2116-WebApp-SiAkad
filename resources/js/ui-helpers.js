export function showAsyncNotification(message, type = 'success') {
    const container = document.getElementById('notification-container');
    if (!container) return;

    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';

    const notification = document.createElement('div');
    notification.className = `relative w-80 rounded-md shadow-lg ${bgColor} text-white text-sm py-3 px-4 mb-2 transition-all duration-300 ease-in-out transform translate-x-full`;

    const messageSpan = document.createElement('span');
    messageSpan.textContent = message;

    const closeButton = document.createElement('button');
    closeButton.innerHTML = '&times;';
    closeButton.className = 'absolute top-1 right-2 text-xl font-bold';

    notification.appendChild(messageSpan);
    notification.appendChild(closeButton);

    const removeNotif = () => {
        notification.classList.add('opacity-0', 'translate-x-full');
        setTimeout(() => notification.remove(), 300);
    };

    closeButton.onclick = removeNotif;
    const timeoutId = setTimeout(removeNotif, 3000);
    notification.onmouseover = () => clearTimeout(timeoutId); // Optional: pause on hover

    container.appendChild(notification);

    // Animate in
    setTimeout(() => notification.classList.remove('translate-x-full'), 10);
}

export function showConfirmationModal({ title, bodyHtml, onConfirm, onCancel, confirmText = 'Ya', cancelText = 'Batal' }) {
    const modal = document.getElementById('confirmation-modal');
    if (!modal) return;

    modal.querySelector('#confirmation-modal-title').textContent = title;
    modal.querySelector('#confirmation-modal-body').innerHTML = bodyHtml;
    const confirmBtn = modal.querySelector('#confirmation-modal-confirm-btn');
    const cancelBtn = modal.querySelector('#confirmation-modal-cancel-btn');

    confirmBtn.textContent = confirmText;
    cancelBtn.textContent = cancelText;

    // Clone and replace to remove old event listeners
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);

    const newCancelBtn = cancelBtn.cloneNode(true);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);

    const hideConfirmationModal = () => modal.classList.add('hidden');

    newConfirmBtn.addEventListener('click', () => {
        onConfirm();
        hideConfirmationModal();
    });
    newCancelBtn.addEventListener('click', () => {
        if (onCancel) {
            onCancel();
        }
        hideConfirmationModal();
    });

    modal.classList.remove('hidden');
}

export function hideModal() {
    const modal = document.getElementById('form-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.querySelector('#form-modal-content').innerHTML = ''; // Clear content
    }
}

export function showModal() {
    const modal = document.getElementById('form-modal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

export async function loadForm(url, callback) {
    const modalContent = document.getElementById('form-modal-content');

    try {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (!response.ok) throw new Error('Failed to load the form.');
        modalContent.innerHTML = await response.text();
        showModal();
        if (callback) {
            callback(modalContent);
        }
    } catch (error) {
        modalContent.innerHTML = `<div class="p-6"><p class="text-red-500">${error.message}</p></div>`;
        showModal();
    }
}
