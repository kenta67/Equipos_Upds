document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach((alert) => {
        setTimeout(() => {
            const bootstrapAlert = window.bootstrap?.Alert?.getOrCreateInstance(alert);
            bootstrapAlert?.close();
        }, 4500);
    });
});
