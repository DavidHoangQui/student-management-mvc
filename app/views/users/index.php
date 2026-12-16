<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>
    <!-- Form tìm kiếm người dùng -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="users">
        <div class="col-md-6">
            <input type="text" name="keyword" class="form-control" placeholder="Tìm theo tên đăng nhập..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">-- Tất cả vai trò --</option>
                <?php foreach ($roles as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $role === $value ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if ($keyword !== '' || $role !== ''): ?>
                <a href="index.php?action=users" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Không tìm thấy người dùng nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($u['username']) ?></strong>
                                <?php if ($u['username'] === $_SESSION['user']['username']): ?>
                                    <span class="badge bg-light text-dark border">Bạn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                    <?= htmlspecialchars($roles[$u['role']] ?? $u['role']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($u['username'] !== $_SESSION['user']['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
