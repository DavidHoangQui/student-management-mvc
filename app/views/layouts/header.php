<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php $currentAction = isset($_GET['action']) ? $_GET['action'] : 'students'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">QLSV MVC</a>
        <?php if (isset($_SESSION['user'])): ?>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentAction, 'student') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=students">Sinh viên</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentAction, 'class') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=classes">Lớp</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentAction, 'major') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=majors">Ngành đào tạo</a>
                </li>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentAction, 'user') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=users">Người dùng</a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        <div class="d-flex align-items-center text-white">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="me-3">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mb-5">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?> alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    <div class="row">
