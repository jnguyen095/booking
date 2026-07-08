<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Các Sân Của Chúng Tôi</h2>
    <div class="row g-4">
        <?php foreach ($courts as $court): ?>
            <div class="col-md-4">
                <div class="card court-card">
                    <?php if (! empty($court['primary_image'])): ?>
                        <img src="<?= base_url($court['primary_image']['image_path']) ?>" alt="<?= esc($court['name']) ?>">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:190px;">
                            <i class="bi bi-image text-muted" style="font-size:2rem;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="p-3">
                        <h6 class="mb-1"><?= esc($court['name']) ?> <span class="text-muted small">#<?= esc($court['court_number']) ?></span></h6>
                        <p class="text-muted small mb-2"><?= esc(court_type_label($court['type'])) ?> &middot; Tối đa <?= (int) $court['capacity'] ?> người chơi</p>
                        <a href="<?= base_url('courts/' . $court['id']) ?>" class="btn btn-sm btn-outline-success">Xem Chi Tiết</a>
                        <a href="<?= base_url('booking/court/' . $court['id']) ?>" class="btn btn-sm btn-brand">Đặt Ngay</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($courts)): ?>
            <p class="text-muted">Chưa có sân nào được đăng. Vui lòng quay lại sau.</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
