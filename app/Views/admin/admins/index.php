<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Tài Khoản Quản Trị</h6>
        <button class="btn btn-primary btn-sm" id="btnAddAdmin" data-bs-toggle="modal" data-bs-target="#adminModal"><i class="bi bi-plus-lg"></i> Thêm Tài Khoản</button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Tên Đăng Nhập</th><th>Họ Tên</th><th>Email</th><th>Vai Trò</th><th>Trạng Thái</th><th>Ghi Đè</th><th>Đăng Nhập Lần Cuối</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($admins as $a): ?>
                <tr>
                    <td><?= esc($a['username']) ?></td>
                    <td><?= esc($a['name']) ?></td>
                    <td><?= esc($a['email'] ?: '-') ?></td>
                    <td>
                        <?php $roleBadge = ['super_admin' => 'danger', 'manager' => 'primary', 'staff' => 'secondary'][$a['role']] ?? 'secondary'; ?>
                        <span class="badge bg-<?= $roleBadge ?>"><?= esc(admin_role_label($a['role'])) ?></span>
                    </td>
                    <td><span class="badge bg-<?= $a['status'] === 'active' ? 'success' : 'secondary' ?>"><?= $a['status'] === 'active' ? 'Hoạt động' : 'Ngừng' ?></span></td>
                    <td><?= $a['can_override_conflict'] ? '<i class="bi bi-check-circle text-success"></i>' : '<i class="bi bi-x-circle text-muted"></i>' ?></td>
                    <td class="small"><?= esc($a['last_login_at'] ?: 'Chưa bao giờ') ?></td>
                    <td><button class="btn btn-sm btn-outline-primary btn-edit-admin"
                        data-id="<?= $a['id'] ?>" data-name="<?= esc($a['name']) ?>" data-email="<?= esc($a['email']) ?>"
                        data-role="<?= esc($a['role']) ?>" data-status="<?= esc($a['status']) ?>" data-override="<?= $a['can_override_conflict'] ?>">
                        <i class="bi bi-pencil"></i></button></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links() ?>
</div>

<div class="modal fade" id="adminModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="adminForm" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Thêm Tài Khoản Quản Trị</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div id="adminFormErrors" class="alert alert-danger d-none"></div>
                <input type="hidden" name="id" id="admin_id">
                <div class="mb-2" id="usernameWrap">
                    <label class="form-label small">Tên Đăng Nhập</label>
                    <input type="text" name="username" id="admin_username" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Họ Tên</label>
                    <input type="text" name="name" id="admin_name" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" id="admin_email" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Mật Khẩu <span class="text-muted" id="passwordHint"></span></label>
                    <input type="password" name="password" id="admin_password" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Vai Trò</label>
                    <select name="role" id="admin_role" class="form-select form-select-sm">
                        <option value="staff">Nhân Viên</option>
                        <option value="manager">Quản Lý</option>
                        <option value="super_admin">Quản Trị Viên Cấp Cao</option>
                    </select>
                    <div class="form-text">Nhân viên: chỉ Bảng Điều Khiển, Đặt Sân, Lịch, Đặt Sân Định Kỳ, Chặn Sân, Khách Hàng.</div>
                </div>
                <div class="mb-2" id="statusWrap" style="display:none;">
                    <label class="form-label small">Trạng Thái</label>
                    <select name="status" id="admin_status" class="form-select form-select-sm">
                        <option value="active">Hoạt Động</option>
                        <option value="inactive">Ngừng Hoạt Động</option>
                    </select>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="can_override_conflict" id="admin_override">
                    <label class="form-check-label small" for="admin_override">Có thể ghi đè xung đột đặt sân</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const adminModal = new bootstrap.Modal('#adminModal');

    $('#btnAddAdmin').on('click', function () {
        $('#adminForm')[0].reset();
        $('#admin_id').val('');
        $('#usernameWrap').show();
        $('#admin_username').prop('required', true);
        $('#statusWrap').hide();
        $('#passwordHint').text('(bắt buộc)');
        $('#admin_password').prop('required', true);
        $('#adminModal .modal-title').text('Thêm Tài Khoản Quản Trị');
        $('#adminFormErrors').addClass('d-none').empty();
    });

    $('.btn-edit-admin').on('click', function () {
        const d = $(this).data();
        $('#admin_id').val(d.id);
        $('#usernameWrap').hide();
        $('#admin_username').prop('required', false);
        $('#admin_name').val(d.name);
        $('#admin_email').val(d.email);
        $('#admin_role').val(d.role);
        $('#admin_status').val(d.status);
        $('#admin_override').prop('checked', d.override == 1);
        $('#statusWrap').show();
        $('#passwordHint').text('(để trống nếu giữ nguyên)');
        $('#admin_password').prop('required', false).val('');
        $('#adminModal .modal-title').text('Sửa Tài Khoản Quản Trị');
        $('#adminFormErrors').addClass('d-none').empty();
        adminModal.show();
    });

    $('#adminForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#admin_id').val();
        const url = id ? '<?= base_url('admin/admins') ?>/' + id : '<?= base_url('admin/admins') ?>';
        $.post(url, $(this).serialize())
            .done(function (res) { adminModal.hide(); pbToast(res.message); setTimeout(() => location.reload(), 600); })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Đã xảy ra lỗi.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#adminFormErrors').removeClass('d-none').html(msg);
            });
    });
});
</script>
<?= $this->endSection() ?>
