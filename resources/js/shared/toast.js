document.addEventListener('DOMContentLoaded', () => {
    const toastEl = document.getElementById('toast');

    if (!toastEl) return;

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
});
