<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card p-3 mb-3">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Tìm Kiếm</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Tên, số điện thoại hoặc email" value="<?= esc($filters['search'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Trạng Thái</label>
            <select name="blacklisted" class="form-select form-select-sm">
                <option value="">Tất Cả</option>
                <option value="0" <?= ($filters['blacklisted'] ?? '') === '0' ? 'selected' : '' ?>>Bình Thường</option>
                <option value="1" <?= ($filters['blacklisted'] ?? '') === '1' ? 'selected' : '' ?>>Danh Sách Đen</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i> Tìm Kiếm</button>
        </div>
    </form>
</div>

<div class="card p-3">
    <h6>Khách Hàng</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Tên</th><th>Số Điện Thoại</th><th>Email</th><th>Trạng Thái</th><th>Ngày Tham Gia</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td><a href="<?= base_url('admin/customers/' . $c['id']) ?>"><?= esc($c['name']) ?></a></td>
                    <td><?= esc($c['phone']) ?></td>
                    <td><?= esc($c['email'] ?: '-') ?></td>
                    <td><?= $c['is_blacklisted'] ? '<span class="badge bg-danger">Danh Sách Đen</span>' : '<span class="badge bg-success">Bình Thường</span>' ?></td>
                    <td><?= format_date($c['created_at']) ?></td>
                    <td><a href="<?= base_url('admin/customers/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($customers)): ?>
                <tr><td colspan="6" class="text-center text-muted">Không tìm thấy khách hàng nào.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links() ?>
</div>
<?= $this->endSection() ?>
