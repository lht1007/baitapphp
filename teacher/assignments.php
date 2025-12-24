<?php
require_once '../includes/auth.php';
requireRole('teacher');
require_once '../includes/db.php';

$teacherId = $_SESSION['user']['id'];

// Lấy các môn của gv
$stmt = $pdo->prepare("SELECT * FROM courses WHERE created_by = ?");
$stmt->execute([$teacherId]);
$courses = $stmt->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = (int)($_POST['course_id'] ?? 0);
    $title     = trim($_POST['title'] ?? '');
    $desc      = trim($_POST['description'] ?? '');
    $deadline  = trim($_POST['deadline'] ?? '');

    if ($course_id <= 0 || $title === '' || $deadline === '') {
        $errors[] = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $stmtIns = $pdo->prepare("
            INSERT INTO assignments (course_id, title, description, deadline)
            VALUES (?,?,?,?)
        ");
        $stmtIns->execute([$course_id, $title, $desc, $deadline]);
    }
}

// Lấy tất cả assignments của gv (theo course)
$stmtA = $pdo->prepare("
    SELECT a.*, c.course_name
    FROM assignments a
    JOIN courses c ON a.course_id = c.id
    WHERE c.created_by = ?
    ORDER BY a.deadline DESC
");
$stmtA->execute([$teacherId]);
$assignments = $stmtA->fetchAll();

$pageTitle = 'Quản lý bài tập';
require_once '../includes/header.php';
?>
<h3>Quản lý bài tập</h3>

<?php if (!$courses): ?>
  <div class="alert alert-warning">
      Bạn chưa có môn học nào. Hãy tạo môn ở trang <a href="courses.php">Quản lý môn học</a>.
  </div>
<?php endif; ?>

<?php if ($errors): ?>
  <div class="alert alert-danger">
      <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
  </div>
<?php endif; ?>

<form method="post" class="mb-4">
  <div class="mb-3">
    <label>Môn học</label>
    <select name="course_id" class="form-control">
      <option value="">-- Chọn môn --</option>
      <?php foreach ($courses as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Tiêu đề bài tập</label>
    <input type="text" name="title" class="form-control">
  </div>
  <div class="mb-3">
    <label>Mô tả</label>
    <textarea name="description" class="form-control" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label>Deadline (yyyy-mm-dd hh:mm:ss)</label>
    <input type="text" name="deadline" class="form-control"
           placeholder="2025-12-31 23:59:59">
  </div>
  <button class="btn btn-primary">Tạo bài tập</button>
</form>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Môn học</th>
      <th>Tiêu đề</th>
      <th>Deadline</th>
      <th>Bài nộp</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($assignments as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['course_name']) ?></td>
        <td><?= htmlspecialchars($a['title']) ?></td>
        <td><?= $a['deadline'] ?></td>
        <td>
          <a class="btn btn-sm btn-secondary"
             href="submissions.php?assignment_id=<?= $a['id'] ?>">Xem bài nộp</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div></body></html>
