<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM NGÀNH ĐÀO TẠO</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3">
                    <label class="form-label">Mã ngành (tối đa 5 ký tự)</label>
                    <input type="text" name="major_code" class="form-control" maxlength="5" value="<?= htmlspecialchars($major_code) ?>" placeholder="VD: KTPM" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên ngành</label>
                    <input type="text" name="major_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($major_name) ?>" required>
                </div>
                <button type="submit" class="btn btn-success">Thêm mới</button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
