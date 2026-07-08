<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <title><?= esc($title ?? 'Đặt Sân Pickleball') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/site.css') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>"><i class="bi bi-circle-half"></i> PicklePro Courts</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Trang Chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('courts') ?>">Sân</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('booking-lookup') ?>">Đặt Sân Của Tôi</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">Giới Thiệu</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>">Liên Hệ</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-light btn-sm fw-semibold" href="<?= base_url('booking') ?>"><i class="bi bi-calendar-plus"></i> Đặt Sân</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php if (session()->getFlashdata('success')): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show"><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show"><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<?= $this->renderSection('content') ?>

<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="bi bi-circle-half"></i> PicklePro Courts</h5>
                <p class="text-white-50 small">Đặt sân pickleball hiện đại. Nhanh chóng, dễ dàng, không cần tài khoản.</p>
            </div>
            <div class="col-md-4">
                <h6>Liên Kết Nhanh</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= base_url('courts') ?>" class="footer-link">Xem Các Sân</a></li>
                    <li><a href="<?= base_url('booking') ?>" class="footer-link">Đặt Sân Ngay</a></li>
                    <li><a href="<?= base_url('booking-lookup') ?>" class="footer-link">Quản Lý Đặt Sân</a></li>
                    <li><a href="<?= base_url('admin/login') ?>" class="footer-link">Đăng Nhập Quản Trị</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Liên Hệ</h6>
                <p class="text-white-50 small mb-1"><i class="bi bi-geo-alt"></i> 123 Sports Avenue, District 1</p>
                <p class="text-white-50 small mb-1"><i class="bi bi-telephone"></i> (028) 1234 5678</p>
                <p class="text-white-50 small"><i class="bi bi-envelope"></i> info@picklepro.example</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-white-50 small mb-0 text-center">&copy; <?= date('Y') ?> PicklePro Courts. Đã đăng ký bản quyền.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/site-common.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
