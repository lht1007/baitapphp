<?php
require_once '../includes/auth.php';
requireRole('student');
require_once '../includes/db.php';

$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT s.*, a.title, c.course_name
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    JOIN courses c ON a.course_id = c.id
    WHERE s.student_id = ?
    ORDER BY s.submitted_at DESC
");
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

$pageTitle = 'Lịch sử nộp bài';
require_once '../includes/header.php';
?>
<h3>Lịch sử nộp bài & điểm</h3>
<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th>Môn học</th>
      <th>Bài tập</th>
      <th>Thời gian nộp</th>
      <th>Điểm</th>
      <th>Nhận xét</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['course_name']) ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['submitted_at']) ?></td>
        <td><?= $r['grade'] === null ? '-' : htmlspecialchars($r['grade']) ?></td>
        <td><?= nl2br(htmlspecialchars($r['comment'] ?? '')) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div></body></html>
