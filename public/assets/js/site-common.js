/**
 * Shared frontend behaviour: CSRF-aware AJAX defaults for the small number
 * of same-site (non /api/*) POSTs the guest pages make (e.g. contact form).
 */
$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const csrfHeader = $('meta[name="csrf-header"]').attr('content') || 'X-CSRF-TOKEN';

    $.ajaxSetup({
        beforeSend: function (xhr, settings) {
            if (csrfToken && !settings.url.includes('/api/')) {
                xhr.setRequestHeader(csrfHeader, csrfToken);
            }
        },
    });
});

function pbToast(message, type = 'success') {
    const id = 'toast-' + Date.now();
    const html = `
        <div id="${id}" class="toast align-items-center text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    let container = document.getElementById('pbToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'pbToastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = 1080;
        document.body.appendChild(container);
    }
    container.insertAdjacentHTML('beforeend', html);
    const toastEl = document.getElementById(id);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}
