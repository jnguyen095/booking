<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <title><?= esc($title ?? 'Bảng điều khiển') ?> · Quản trị · Đặt Sân Pickleball</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 16%22><text y=%2213%22 font-size=%2214%22>🥒</text></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.11/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="bi bi-circle-half"></i>
            <span>Quản Trị Pickleball</span>
        </div>
        <?php
            $__role = session()->get('admin_role');
            $__isManagerUp = in_array($__role, ['super_admin', 'manager'], true);
        ?>
        <nav class="sidebar-nav">
            <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Bảng Điều Khiển
            </a>
            <a href="<?= base_url('admin/bookings') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/bookings') ? 'active' : '' ?>">
                <i class="bi bi-journal-check"></i> Đặt Sân
            </a>
            <a href="<?= base_url('admin/calendar') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/calendar') ? 'active' : '' ?>">
                <i class="bi bi-calendar3"></i> Lịch
            </a>
            <a href="<?= base_url('admin/recurring-bookings') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/recurring-bookings') ? 'active' : '' ?>">
                <i class="bi bi-arrow-repeat"></i> Đặt Sân Định Kỳ
            </a>
            <a href="<?= base_url('admin/court-blocks') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/court-blocks') ? 'active' : '' ?>">
                <i class="bi bi-cone-striped"></i> Chặn Sân
            </a>
            <a href="<?= base_url('admin/customers') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/customers') ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Khách Hàng
            </a>
            <?php if ($__isManagerUp): ?>
            <a href="<?= base_url('admin/courts') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/courts') ? 'active' : '' ?>">
                <i class="bi bi-grid-3x3-gap"></i> Sân
            </a>
            <a href="<?= base_url('admin/pricing') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/pricing') ? 'active' : '' ?>">
                <i class="bi bi-tag"></i> Bảng Giá
            </a>
            <a href="<?= base_url('admin/coupons') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/coupons') ? 'active' : '' ?>">
                <i class="bi bi-ticket-perforated"></i> Mã Giảm Giá
            </a>
            <a href="<?= base_url('admin/reports') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/reports') ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-line"></i> Báo Cáo
            </a>
            <a href="<?= base_url('admin/audit-logs') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/audit-logs') ? 'active' : '' ?>">
                <i class="bi bi-shield-check"></i> Nhật Ký Hoạt Động
            </a>
            <a href="<?= base_url('admin/settings') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/settings') ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Cài Đặt
            </a>
            <?php endif; ?>
            <?php if ($__role === 'super_admin'): ?>
            <a href="<?= base_url('admin/admins') ?>" class="nav-link <?= str_starts_with(uri_string(), 'admin/admins') ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i> Tài Khoản Quản Trị
            </a>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <h5 class="mb-0 flex-grow-1"><?= esc($title ?? 'Bảng điều khiển') ?></h5>
            <a href="<?= base_url('/') ?>" target="_blank" class="btn btn-sm btn-outline-secondary me-2">
                <i class="bi bi-box-arrow-up-right"></i> Xem Trang Web
            </a>
            <div class="dropdown">
                <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?= esc(session()->get('admin_name')) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted small"><?= esc(admin_role_label($__role)) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= base_url('admin/change-password') ?>"><i class="bi bi-key"></i> Đổi Mật Khẩu</a></li>
                    <li><a class="dropdown-item" href="<?= base_url('admin/logout') ?>"><i class="bi bi-box-arrow-right"></i> Đăng Xuất</a></li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.11/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.11/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/i18n/vi.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="<?= base_url('assets/js/admin-common.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
