<?php
require_once '../includes/db.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Vui lòng nhập email và mật khẩu.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = "Sai email hoặc mật khẩu.";
        } else {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'fullname' => $user['fullname'],
                'email'    => $user['email'],
                'role'     => $user['role']
            ];
            if ($user['role'] === 'teacher') {
                header('Location: ../teacher/index.php');
            } else {
                header('Location: ../student/index.php');
            }
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Đăng nhập</title>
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
        <div class="card-header text-center">Đăng nhập</div>
        <div class="card-body">
          <?php if ($errors): ?>
              <div class="alert alert-danger">
                  <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
              </div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control"
                     value="<?= htmlspecialchars($email ?? '') ?>">
            </div>
            <div class="mb-3">
              <label>Mật khẩu</label>
              <input type="password" name="password" class="form-control">
            </div>
            <button class="btn btn-primary w-100">Đăng nhập</button>
            <a href="register.php" class="d-block text-center mt-3">
                Chưa có tài khoản? Đăng ký
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
