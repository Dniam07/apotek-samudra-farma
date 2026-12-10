// Apotek Samudra Farma — Lightweight UI helpers (zero build step)
document.addEventListener('DOMContentLoaded', () => {
    // Confirm dialog on destructive delete forms
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });
});
