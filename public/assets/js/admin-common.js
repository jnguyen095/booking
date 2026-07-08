/**
 * Shared admin portal behaviour: CSRF-aware AJAX defaults, sidebar toggle,
 * and small helpers reused across admin pages.
 */
$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const csrfHeader = $('meta[name="csrf-header"]').attr('content') || 'X-CSRF-TOKEN';

    $.ajaxSetup({
        beforeSend: function (xhr) {
            if (csrfToken) {
                xhr.setRequestHeader(csrfHeader, csrfToken);
            }
        },
    });

    // If the server rotates the CSRF token in a JSON response, keep the meta tag in sync.
    $(document).ajaxComplete(function (event, xhr) {
        try {
            const json = JSON.parse(xhr.responseText);
            if (json && json.csrf_hash) {
                $('meta[name="csrf-token"]').attr('content', json.csrf_hash);
            }
        } catch (e) { /* not JSON, ignore */ }
    });

    $('#sidebarToggle').on('click', function () {
        $('#adminSidebar').toggleClass('show');
    });

    $('[data-select2]').select2({ theme: 'bootstrap-5', width: '100%', language: 'vi' });

    if ($.fn.DataTable) {
        $('.datatable').DataTable({
            pageLength: 10,
            lengthChange: false,
            language: {
                search: '',
                searchPlaceholder: 'Tìm kiếm...',
                emptyTable: 'Không có dữ liệu',
                info: 'Hiển thị _START_ đến _END_ trong _TOTAL_ mục',
                infoEmpty: 'Hiển thị 0 đến 0 trong 0 mục',
                infoFiltered: '(lọc từ _MAX_ mục)',
                lengthMenu: 'Hiển thị _MENU_ mục',
                loadingRecords: 'Đang tải...',
                processing: 'Đang xử lý...',
                zeroRecords: 'Không tìm thấy kết quả phù hợp',
                paginate: { first: 'Đầu', last: 'Cuối', next: 'Sau', previous: 'Trước' },
            },
        });
    }
});

/**
 * Small toast helper used across admin AJAX handlers.
 */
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
