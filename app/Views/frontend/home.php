<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<section class="hero">
    <div class="container text-center">
        <h1 class="display-5">Đặt Sân Pickleball Chỉ Trong Vài Giây</h1>
        <p class="lead">Không cần tài khoản. Chọn ngày, chọn sân, và bạn đã có lịch chơi.</p>
        <a href="<?= base_url('booking') ?>" class="btn btn-light btn-lg fw-semibold mt-2"><i class="bi bi-calendar-plus"></i> Đặt Sân Ngay</a>
    </div>
</section>

<section class="container py-5">
    <div class="row text-center g-4 mb-4">
        <div class="col-md-4">
            <div class="step-badge mx-auto mb-2">1</div>
            <h6>Chọn Ngày &amp; Sân</h6>
            <p class="text-muted small">Xem tình trạng còn trống theo thời gian thực trên tất cả các sân.</p>
        </div>
        <div class="col-md-4">
            <div class="step-badge mx-auto mb-2">2</div>
            <h6>Nhập Thông Tin Của Bạn</h6>
            <p class="text-muted small">Chỉ cần họ tên và số điện thoại - không cần đăng ký tài khoản.</p>
        </div>
        <div class="col-md-4">
            <div class="step-badge mx-auto mb-2">3</div>
            <h6>Nhận Mã Đặt Sân</h6>
            <p class="text-muted small">Xác nhận ngay lập tức. Dùng mã này để tra cứu hoặc hủy bất cứ lúc nào.</p>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Các Sân Của Chúng Tôi</h3>
        <a href="<?= base_url('courts') ?>" class="btn btn-outline-success btn-sm">Xem Tất Cả</a>
    </div>
    <div class="row g-4">
        <?php foreach (array_slice($courts, 0, 6) as $court): ?>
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
                        <h6 class="mb-1"><?= esc($court['name']) ?></h6>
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
</section>
<?= $this->endSection() ?>
