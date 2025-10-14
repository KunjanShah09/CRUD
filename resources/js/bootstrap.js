import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

// Listen to broadcasted events
window.Echo.channel('students')
    .listen('.student.create', (e) => {
        showNotification(`🎉 New student created: ${e.name}`);
    })
    .listen('.student.update', (e) => {
        showNotification(`✏️ Student updated: ${e.name}`);
    })
    .listen('.student.delete', (e) => {
        showNotification(`🗑️ Student deleted: ${e.name}`);
    });

// Simple toast notification (Bootstrap 5 or custom)
function showNotification(message) {
    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-bg-primary border-0 show position-fixed top-0 end-0 m-3';
    toast.role = 'alert';
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}
