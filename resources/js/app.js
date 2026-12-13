import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const alerts = window.appAlerts || {};

const showAlert = (icon, title, text) => {
    if (!text || typeof Swal === 'undefined') {
        return;
    }

    Swal.fire({
        icon,
        title,
        text,
        confirmButtonText: 'OK',
    });
};

document.addEventListener('DOMContentLoaded', () => {
    showAlert('success', 'Berhasil', alerts.success ?? alerts.status);
    showAlert('error', 'Terjadi Kesalahan', alerts.error);
    showAlert('warning', 'Perhatian', alerts.warning);

    if (Array.isArray(alerts.errors) && alerts.errors.length > 0) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: `<ul style="text-align:left; margin:0; padding-left:1rem;">${alerts.errors.map((err) => `<li>${err}</li>`).join('')}</ul>`,
            confirmButtonText: 'OK',
        });
    }

    const deleteForms = document.querySelectorAll('.js-delete-form');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                form.submit();
                return;
            }

            const message = form.dataset.deleteMessage || 'Yakin ingin menghapus data ini?';

            Swal.fire({
                icon: 'warning',
                title: 'Konfirmasi Hapus',
                text: message,
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    const confirmForms = document.querySelectorAll('.js-confirm-form');
    confirmForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                form.submit();
                return;
            }

            const message = form.dataset.confirmMessage || 'Yakin ingin melanjutkan?';
            const title = form.dataset.confirmTitle || 'Konfirmasi';

            Swal.fire({
                icon: 'question',
                title,
                text: message,
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
