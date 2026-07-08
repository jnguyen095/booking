<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">Liên Hệ Với Chúng Tôi</h2>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form action="<?= base_url('contact') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Họ Tên</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nội Dung</label>
                    <textarea name="message" class="form-control" rows="4" required><?= old('message') ?></textarea>
                </div>
                <button type="submit" class="btn btn-brand">Gửi Tin Nhắn</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
