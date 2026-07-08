<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lại Mật Khẩu · Quản Trị Pickleball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0f2942, #1e9e5a); min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', Roboto, sans-serif; }
        .login-card { max-width: 400px; width: 100%; margin: auto; border: none; border-radius: 1rem; box-shadow: 0 20px 50px rgba(0,0,0,.25); }
        .btn-primary { background: #1e9e5a; border-color: #1e9e5a; }
    </style>
</head>
<body>
<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <h5 class="mb-3">Đặt Mật Khẩu Mới</h5>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/reset-password/' . $token) ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Mật Khẩu Mới</label>
                    <input type="password" name="password" class="form-control" minlength="8" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Xác Nhận Mật Khẩu Mới</label>
                    <input type="password" name="password_confirm" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Đặt Lại Mật Khẩu</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
