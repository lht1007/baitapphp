<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (empty($_SESSION['user'])) {
        // Tất cả trang trong folder con (student, teacher) đều dùng ../auth/login.php
        header('Location: ../auth/login.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        echo "Bạn không có quyền truy cập trang này.";
        exit;
    }
}
