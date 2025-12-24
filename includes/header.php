<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?? 'Hệ thống nộp bài tập' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">Online Assignment</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <?php if ($user): ?>
            <li class="nav-item">
                <span class="navbar-text me-3">
                    <?= htmlspecialchars($user['fullname']) ?> (<?= $user['role'] ?>)
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../auth/logout.php">Đăng xuất</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="../auth/login.php">Đăng nhập</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
</div>
</body>
</html>