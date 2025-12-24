<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'teacher') {
        header('Location: teacher/index.php');
    } else {
        header('Location: student/index.php');
    }
    exit;
}

// Nếu chưa đăng nhập thì chuyển đến login
header('Location: auth/login.php');
exit;
