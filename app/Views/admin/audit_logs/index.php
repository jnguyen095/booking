<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3">
    <h6>Nhật Ký Hoạt Động</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover">
            <thead><tr><th>Ngày/Giờ</th><th>Quản Trị Viên</th><th>Hành Động</th><th>Mô-đun</th><th>Mô Tả</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td class="text-nowrap"><?= esc($log['created_at']) ?></td>
                    <td><?= esc($log['admin_name'] ?? 'Hệ thống') ?></td>
                    <td><code><?= esc($log['action']) ?></code></td>
                    <td><?= esc($log['module']) ?></td>
                    <td class="small"><?= esc($log['description']) ?></td>
                    <td class="small text-muted"><?= esc($log['ip_address']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($logs)): ?>
                <tr><td colspan="6" class="text-center text-muted">Chưa có nhật ký hoạt động nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links() ?>
</div>
<?= $this->endSection() ?>
