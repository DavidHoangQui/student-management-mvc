<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM LỚP MỚI</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=class-create">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" maxlength="15" value="<?= htmlspecialchars($class['class_code']) ?>" placeholder="VD: DA24TTA" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($class['class_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ngành đào tạo</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn ngành --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code']) ?>" <?= $class['major_code'] === $m['major_code'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['major_name']) ?> (<?= htmlspecialchars($m['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Thêm mới</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
