<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/courts') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay Lại Danh Sách Sân</a>
</div>

<div class="card p-3 mb-3">
    <h6>Tải Ảnh Cho "<?= esc($court['name']) ?>"</h6>
    <form id="uploadForm" enctype="multipart/form-data">
        <div class="input-group">
            <input type="file" name="images[]" id="imagesInput" class="form-control" accept="image/png,image/jpeg,image/webp" multiple required>
            <button class="btn btn-primary" type="submit"><i class="bi bi-upload"></i> Tải Lên</button>
        </div>
        <div class="form-text">JPEG, PNG hoặc WEBP. Tối đa 5MB mỗi ảnh. Ảnh sẽ được tự động thay đổi kích thước và tối ưu hóa.</div>
    </form>
</div>

<div class="card p-3">
    <h6>Thư Viện Ảnh</h6>
    <div class="row g-3" id="imageGallery">
        <?php foreach ($court['images'] as $image): ?>
            <div class="col-6 col-md-3" data-image-id="<?= $image['id'] ?>">
                <div class="position-relative border rounded overflow-hidden">
                    <img src="<?= base_url($image['image_path']) ?>" class="w-100" style="height:140px;object-fit:cover">
                    <?php if ($image['is_primary']): ?>
                        <span class="badge bg-success position-absolute top-0 start-0 m-1">Ảnh Chính</span>
                    <?php endif; ?>
                    <div class="p-2 d-flex justify-content-between bg-light">
                        <?php if (! $image['is_primary']): ?>
                            <button class="btn btn-sm btn-outline-primary btn-set-primary" data-id="<?= $image['id'] ?>">Đặt Làm Ảnh Chính</button>
                        <?php else: ?>
                            <span></span>
                        <?php endif; ?>
                        <button class="btn btn-sm btn-outline-danger btn-delete-image" data-id="<?= $image['id'] ?>"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($court['images'])): ?>
            <p class="text-muted">Chưa có ảnh nào được tải lên.</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    $('#uploadForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '<?= base_url('admin/courts/' . $court['id'] . '/images') ?>',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
        }).done(function (res) {
            pbToast(res.message);
            setTimeout(() => location.reload(), 700);
        }).fail(function (xhr) {
            pbToast(xhr.responseJSON?.message || 'Tải ảnh thất bại.', 'danger');
        });
    });

    $(document).on('click', '.btn-delete-image', function () {
        if (!confirm('Xóa ảnh này?')) return;
        const id = $(this).data('id');
        $.post('<?= base_url('admin/courts/images') ?>/' + id + '/delete').done(function (res) {
            pbToast(res.message);
            setTimeout(() => location.reload(), 500);
        });
    });

    $(document).on('click', '.btn-set-primary', function () {
        const id = $(this).data('id');
        $.post('<?= base_url('admin/courts/images') ?>/' + id + '/primary', { court_id: <?= $court['id'] ?> }).done(function (res) {
            pbToast(res.message);
            setTimeout(() => location.reload(), 500);
        });
    });
});
</script>
<?= $this->endSection() ?>
