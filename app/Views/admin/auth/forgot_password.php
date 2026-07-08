<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên Mật Khẩu · Quản Trị Pickleball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0f2942, #1e9e5a); min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', Roboto, sans-serif; }
        .login-card { max-width: 400px; width: 100%; margin: auto; border: none; border-radius: 1rem; box-shadow: 0 20px 50px rgba(0,0,0,.25); }
        .btn-primary { background: #1e9e5a; border-color: #1e9e5a; }
        .btn-primary:hover { background: #157a45; border-color: #157a45; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <h5 class="mb-3">Đặt Lại Mật Khẩu</h5>
            <p class="text-muted small">Nhập tên đăng nhập hoặc email của bạn, chúng tôi sẽ tạo liên kết đặt lại mật khẩu.</p>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/forgot-password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Tên Đăng Nhập hoặc Email</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <button type="submit" class="btn btn-primary w-100">Gửi Liên Kết Đặt Lại</button>
            </form>
            <div class="text-center mt-3">
                <a href="<?= base_url('admin/login') ?>" class="small text-decoration-none">Quay lại đăng nhập</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
