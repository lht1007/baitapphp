<?php
require_once '../includes/auth.php';
requireRole('student');
$pageTitle = 'Trang sinh viên';
require_once '../includes/header.php';
?>
<h3>Trang sinh viên</h3>
<p>Chọn chức năng:</p>
<ul>
    <li><a href="assignments.php">Danh sách bài tập</a></li>
    <li><a href="history.php">Lịch sử nộp bài & điểm</a></li>
</ul>
</div></body></html>
