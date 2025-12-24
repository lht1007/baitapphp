<?php
require_once '../includes/db.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($fullname === '' || $email === '' || $password === '') {
        $errors[] = "Vui lòng nhập đầy đủ thông tin.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }
    if ($password !== $confirm) {
        $errors[] = "Mật khẩu nhập lại không khớp.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email đã tồn tại.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare(
                "INSERT INTO users(fullname,email,password,role) VALUES (?,?,?, 'student')"
            );
            $stmt->execute([$fullname, $email, $hash]);

            $_SESSION['success'] = "Đăng ký thành công, mời đăng nhập.";
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng ký</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card">
        <div class="card-header text-center">Đăng ký sinh viên</div>
        <div class="card-body">
          <?php if ($errors): ?>
              <div class="alert alert-danger">
                  <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
              </div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label>Họ tên</label>
              <input type="text" name="fullname" class="form-control"
                     value="<?= htmlspecialchars($fullname ?? '') ?>">
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control"
                     value="<?= htmlspecialchars($email ?? '') ?>">
            </div>
            <div class="mb-3">
              <label>Mật khẩu</label>
              <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
              <label>Nhập lại mật khẩu</label>
              <input type="password" name="confirm" class="form-control">
            </div>
            <button class="btn btn-primary w-100">Đăng ký</button>
            <a href="login.php" class="d-block text-center mt-3">
                Đã có tài khoản? Đăng nhập
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
