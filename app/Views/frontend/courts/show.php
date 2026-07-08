<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <?php if (! empty($court['images'])): ?>
                <div id="courtCarousel" class="carousel slide rounded overflow-hidden mb-3" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($court['images'] as $i => $image): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <img src="<?= base_url($image['image_path']) ?>" class="d-block w-100" style="height:400px;object-fit:cover" alt="">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($court['images']) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#courtCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#courtCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center bg-light rounded mb-3" style="height:300px;">
                    <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                </div>
            <?php endif; ?>

            <h2 class="fw-bold"><?= esc($court['name']) ?> <span class="text-muted fs-6">#<?= esc($court['court_number']) ?></span></h2>
            <p class="text-muted"><?= esc(court_type_label($court['type'])) ?> &middot; Tối đa <?= (int) $court['capacity'] ?> người chơi &middot; <?= court_status_badge($court['status']) ?></p>
            <p><?= nl2br(esc($court['description'] ?? 'Chưa có mô tả.')) ?></p>

            <?php if (! empty($court['amenities'])): ?>
                <h6 class="mt-4">Tiện Ích</h6>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($court['amenities'] as $amenity): ?>
                        <span class="badge bg-light text-dark border"><i class="bi bi-check-circle text-success"></i> <?= esc(amenity_label($amenity)) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-5">
            <div class="card p-4">
                <h5>Sẵn sàng chơi chưa?</h5>
                <p class="text-muted small">Kiểm tra tình trạng còn trống theo thời gian thực và đặt sân này ngay.</p>
                <a href="<?= base_url('booking/court/' . $court['id']) ?>" class="btn btn-brand w-100">
                    <i class="bi bi-calendar-plus"></i> Đặt Sân Này
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
