<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH NGÀNH ĐÀO TẠO</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành</a>
        <?php endif; ?>
    </div>
    <!-- Form tìm kiếm ngành -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="majors">
        <div class="col">
            <input type="text" name="keyword" class="form-control" placeholder="Tìm theo mã ngành hoặc tên ngành..." value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if ($keyword !== ''): ?>
                <a href="index.php?action=majors" class="btn btn-outline-secondary">Xóa tìm kiếm</a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã ngành</th>
                    <th>Tên ngành</th>
                    <th class="text-center">Số lớp</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Không tìm thấy ngành nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majors as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($m['major_name']) ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int) $m['class_count'] ?></span></td>
                            <td class="text-center">
                                <a href="index.php?action=classes&major_code=<?= urlencode($m['major_code']) ?>" class="btn btn-info btn-sm">Xem lớp</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa ngành này?')">Xóa</a>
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
