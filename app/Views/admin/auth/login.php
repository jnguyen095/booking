<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị · Đặt Sân Pickleball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0f2942, #1e9e5a); min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', Roboto, sans-serif; }
        .login-card { max-width: 400px; width: 100%; margin: auto; border: none; border-radius: 1rem; box-shadow: 0 20px 50px rgba(0,0,0,.25); }
        .login-brand { text-align: center; padding: 2rem 2rem 0; }
        .login-brand i { font-size: 2.5rem; color: #1e9e5a; }
        .btn-primary { background: #1e9e5a; border-color: #1e9e5a; }
        .btn-primary:hover { background: #157a45; border-color: #157a45; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="login-brand">
            <i class="bi bi-circle-half"></i>
            <h4 class="mt-2 mb-0">Cổng Quản Trị Pickleball</h4>
            <p class="text-muted small">Đăng nhập để quản lý sân &amp; đặt sân</p>
        </div>
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('reset_url')): ?>
                <div class="alert alert-info py-2 small">
                    Gửi email chưa được cấu hình trong môi trường này. Dùng liên kết sau để đặt lại mật khẩu:<br>
                    <a href="<?= esc(session()->getFlashdata('reset_url')) ?>"><?= esc(session()->getFlashdata('reset_url')) ?></a>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Tên Đăng Nhập</label>
                    <input type="text" name="username" class="form-control" value="<?= old('username') ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật Khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Đăng Nhập</button>
            </form>
            <div class="text-center mt-3">
                <a href="<?= base_url('admin/forgot-password') ?>" class="small text-decoration-none">Quên mật khẩu?</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
