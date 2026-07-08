<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Tất Cả Các Sân</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#courtModal" id="btnAddCourt">
            <i class="bi bi-plus-lg"></i> Thêm Sân
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle datatable" id="courtsTable">
            <thead>
            <tr>
                <th>#</th><th>Ảnh</th><th>Tên Sân</th><th>Số Sân</th><th>Loại</th><th>Sức Chứa</th><th>Trạng Thái</th><th>Thứ Tự</th><th>Thao Tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($courts as $court): ?>
                <tr>
                    <td><?= (int) $court['id'] ?></td>
                    <td>
                        <?php if (! empty($court['primary_image'])): ?>
                            <img src="<?= base_url($court['primary_image']['image_path']) ?>" class="rounded" style="width:48px;height:36px;object-fit:cover">
                        <?php else: ?>
                            <span class="text-muted small">Chưa có ảnh</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($court['name']) ?></td>
                    <td><?= esc($court['court_number']) ?></td>
                    <td><?= esc(court_type_label($court['type'])) ?></td>
                    <td><?= (int) $court['capacity'] ?></td>
                    <td><?= court_status_badge($court['status']) ?></td>
                    <td><?= (int) $court['display_order'] ?></td>
                    <td>
                        <a href="<?= base_url('admin/courts/' . $court['id'] . '/images') ?>" class="btn btn-sm btn-outline-secondary" title="Quản Lý Ảnh"><i class="bi bi-images"></i></a>
                        <button class="btn btn-sm btn-outline-primary btn-edit-court" data-id="<?= $court['id'] ?>" title="Sửa"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger btn-delete-court" data-id="<?= $court['id'] ?>" title="Xóa"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Court Modal -->
<div class="modal fade" id="courtModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="courtForm" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm Sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="courtFormErrors" class="alert alert-danger d-none"></div>
                <input type="hidden" name="id" id="court_id">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tên Sân</label>
                        <input type="text" name="name" id="court_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số Sân</label>
                        <input type="text" name="court_number" id="court_number" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Loại Sân</label>
                        <select name="type" id="court_type" class="form-select">
                            <option value="outdoor">Ngoài Trời</option>
                            <option value="indoor">Trong Nhà</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Trạng Thái</label>
                        <select name="status" id="court_status" class="form-select">
                            <option value="active">Đang Hoạt Động</option>
                            <option value="maintenance">Bảo Trì</option>
                            <option value="disabled">Ngừng Hoạt Động</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số Người Chơi Tối Đa</label>
                        <input type="number" name="capacity" id="court_capacity" class="form-control" value="4" min="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Thứ Tự Hiển Thị</label>
                        <input type="number" name="display_order" id="court_display_order" class="form-control" value="0" min="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mô Tả</label>
                        <textarea name="description" id="court_description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tiện Ích</label>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach ($amenities as $amenity): ?>
                                <div class="form-check">
                                    <input class="form-check-input amenity-check" type="checkbox" name="amenities[]" value="<?= esc($amenity) ?>" id="amenity_<?= esc($amenity) ?>">
                                    <label class="form-check-label" for="amenity_<?= esc($amenity) ?>"><?= esc(amenity_label($amenity)) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu Sân</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const courtModal = new bootstrap.Modal('#courtModal');

    $('#btnAddCourt').on('click', function () {
        $('#courtForm')[0].reset();
        $('#court_id').val('');
        $('.amenity-check').prop('checked', false);
        $('#courtModal .modal-title').text('Thêm Sân');
        $('#courtFormErrors').addClass('d-none').empty();
    });

    $('.btn-edit-court').on('click', function () {
        const id = $(this).data('id');
        $.getJSON('<?= base_url('admin/courts') ?>/' + id + '/edit', function (res) {
            const c = res.court;
            $('#court_id').val(c.id);
            $('#court_name').val(c.name);
            $('#court_number').val(c.court_number);
            $('#court_type').val(c.type);
            $('#court_status').val(c.status);
            $('#court_capacity').val(c.capacity);
            $('#court_display_order').val(c.display_order);
            $('#court_description').val(c.description);
            $('.amenity-check').prop('checked', false);
            (c.amenities || []).forEach(a => $('#amenity_' + a).prop('checked', true));
            $('#courtModal .modal-title').text('Sửa Sân');
            $('#courtFormErrors').addClass('d-none').empty();
            courtModal.show();
        });
    });

    $('#courtForm').on('submit', function (e) {
        e.preventDefault();
        const id = $('#court_id').val();
        const url = id ? '<?= base_url('admin/courts') ?>/' + id : '<?= base_url('admin/courts') ?>';

        $.post(url, $(this).serialize())
            .done(function (res) {
                courtModal.hide();
                pbToast(res.message);
                setTimeout(() => location.reload(), 600);
            })
            .fail(function (xhr) {
                const res = xhr.responseJSON;
                let msg = res?.message || 'Đã xảy ra lỗi.';
                if (res?.errors) msg += '<ul class="mb-0">' + Object.values(res.errors).map(e => `<li>${e}</li>`).join('') + '</ul>';
                $('#courtFormErrors').removeClass('d-none').html(msg);
            });
    });

    $('.btn-delete-court').on('click', function () {
        if (!confirm('Xóa sân này? Hành động này không thể hoàn tác.')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/courts') ?>/' + id + '/delete')
            .done(function (res) {
                pbToast(res.message);
                setTimeout(() => location.reload(), 600);
            })
            .fail(function (xhr) {
                pbToast(xhr.responseJSON?.message || 'Không thể xóa sân.', 'danger');
            });
    });
});
</script>
<?= $this->endSection() ?>
