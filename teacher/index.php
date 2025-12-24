<?php
require_once '../includes/auth.php';
requireRole('teacher');
$pageTitle = 'Trang giảng viên';
require_once '../includes/header.php';
?>
<h3>Trang giảng viên</h3>
<p>Chọn chức năng:</p>
<ul>
    <li><a href="courses.php">Quản lý môn học</a></li>
    <li><a href="assignments.php">Quản lý bài tập</a></li>
</ul>
</div></body></html>
