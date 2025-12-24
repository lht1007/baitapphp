<?php
require_once '../includes/auth.php';
requireRole('student');
require_once '../includes/db.php';

$userId = $_SESSION['user']['id'];

$stmt = $pdo->query("
    SELECT a.*, c.course_name
    FROM assignments a
    JOIN courses c ON a.course_id = c.id
    ORDER BY a.deadline DESC
");
$assignments = $stmt->fetchAll();

$pageTitle = 'Danh sách bài tập';
require_once '../includes/header.php';
?>
<h3>Danh sách bài tập</h3>
<table class="table table-bordered table-hover mt-3">
  <thead>
    <tr>
      <th>Môn học</th>
      <th>Tiêu đề</th>
      <th>Deadline</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($assignments as $a): ?>
    <tr>
      <td><?= htmlspecialchars($a['course_name']) ?></td>
      <td><?= htmlspecialchars($a['title']) ?></td>
      <td><?= htmlspecialchars($a['deadline']) ?></td>
      <td>
        <a class="btn btn-sm btn-primary"
           href="submit.php?id=<?= $a['id'] ?>">Nộp bài</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div></body></html>
