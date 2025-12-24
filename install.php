<?php
require_once __DIR__ . '/includes/db.php';

$email = 'teacher@example.com';
$name  = 'Giảng viên 1';
$pass  = '123456';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    echo "Tài khoản giảng viên đã tồn tại.";
} else {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare(
        "INSERT INTO users(fullname,email,password,role) VALUES (?,?,?, 'teacher')"
    );
    $stmt->execute([$name, $email, $hash]);
    echo "Tạo tài khoản giảng viên thành công!<br>";
    echo "Email: $email<br>Mật khẩu: $pass";
}
