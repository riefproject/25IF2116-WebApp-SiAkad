import './bootstrap';
import { showConfirmationModal } from './ui-helpers.js';

document.addEventListener('DOMContentLoaded', function() {
    const logoutLink = document.getElementById('logout-link');
    logoutLink?.addEventListener('click', function(event) {
        event.preventDefault();
        showConfirmationModal({
            title: 'Konfirmasi Logout',
            bodyHtml: '<p>Apakah Anda yakin akan logout?</p>',
            onConfirm: () => {
                logoutLink.closest('form').submit();
            }
        });
    });
});

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
