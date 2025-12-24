<?php
require_once '../includes/auth.php';
requireRole('teacher');
require_once '../includes/db.php';

$assignment_id = (int)($_GET['assignment_id'] ?? 0);
if ($assignment_id <= 0) {
    die("Thiếu assignment_id.");
}

// Lấy info bài tập
$stmtInfo = $pdo->prepare("
    SELECT a.*, c.course_name
    FROM assignments a
    JOIN courses c ON a.course_id = c.id
    WHERE a.id = ?
");
$stmtInfo->execute([$assignment_id]);
$assignment = $stmtInfo->fetch();
if (!$assignment) {
    die("Bài tập không tồn tại.");
}

// Xử lý chấm điểm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sid     = (int)($_POST['submission_id'] ?? 0);
    $grade   = $_POST['grade'] === '' ? null : (float)$_POST['grade'];
    $comment = trim($_POST['comment'] ?? '');

    $stmtUp = $pdo->prepare("
        UPDATE submissions
        SET grade = ?, comment = ?
        WHERE id = ?
    ");
    $stmtUp->execute([$grade, $comment, $sid]);

    header('Location: submissions.php?assignment_id=' . $assignment_id);
    exit;
}

// Lấy danh sách bài nộp
$stmt = $pdo->prepare("
    SELECT s.*, u.fullname
    FROM submissions s
    JOIN users u ON s.student_id = u.id
    WHERE s.assignment_id = ?
    ORDER BY s.submitted_at DESC
");
$stmt->execute([$assignment_id]);
$subs = $stmt->fetchAll();

$pageTitle = 'Bài nộp';
require_once '../includes/header.php';
?>
<h3>Bài nộp cho: <?= htmlspecialchars($assignment['title']) ?>
    (<?= htmlspecialchars($assignment['course_name']) ?>)
</h3>

<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th>Sinh viên</th>
      <th>Thời gian nộp</th>
      <th>File</th>
      <th>Điểm</th>
      <th>Nhận xét</th>
      <th>Chấm</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($subs as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['fullname']) ?></td>
        <td><?= $s['submitted_at'] ?></td>
        <td>
          <a href="../uploads/<?= htmlspecialchars($s['file_path']) ?>"
             target="_blank">Tải xuống</a>
        </td>
        <td><?= $s['grade'] === null ? '-' : htmlspecialchars($s['grade']) ?></td>
        <td><?= nl2br(htmlspecialchars($s['comment'] ?? '')) ?></td>
        <td>
          <form method="post" class="d-flex gap-2">
            <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
            <input type="number" step="0.1" name="grade"
                   class="form-control form-control-sm"
                   style="max-width:80px"
                   value="<?= htmlspecialchars($s['grade'] ?? '') ?>"
                   placeholder="Điểm">
            <input type="text" name="comment"
                   class="form-control form-control-sm"
                   placeholder="Nhận xét"
                   value="<?= htmlspecialchars($s['comment'] ?? '') ?>">
            <button class="btn btn-sm btn-success">Lưu</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div></body></html>
