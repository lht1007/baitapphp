<?php
require_once '../includes/auth.php';
requireRole('student');
require_once '../includes/db.php';

$assignment_id = (int)($_GET['id'] ?? 0);
$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("
    SELECT a.*, c.course_name
    FROM assignments a
    JOIN courses c ON a.course_id = c.id
    WHERE a.id = ?
");
$stmt->execute([$assignment_id]);
$assignment = $stmt->fetch();

if (!$assignment) {
    die("Bài tập không tồn tại.");
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Vui lòng chọn file.";
    } else {
        $file = $_FILES['file'];
        $allowed = ['pdf', 'doc', 'docx', 'zip', 'rar'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Chỉ cho phép: " . implode(', ', $allowed);
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            $errors[] = "File quá lớn (max 10MB).";
        }

        if (!$errors) {
            $newName = uniqid('sub_') . '.' . $ext;
            $uploadPath = __DIR__ . '/../uploads/' . $newName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Nếu đã có submission trước đó thì update, không thì insert
                $stmtCheck = $pdo->prepare("
                    SELECT id FROM submissions
                    WHERE assignment_id = ? AND student_id = ?
                ");
                $stmtCheck->execute([$assignment_id, $userId]);
                $exist = $stmtCheck->fetch();

                if ($exist) {
                    $stmtUp = $pdo->prepare("
                        UPDATE submissions
                        SET file_path = ?, submitted_at = NOW()
                        WHERE id = ?
                    ");
                    $stmtUp->execute([$newName, $exist['id']]);
                } else {
                    $stmtIns = $pdo->prepare("
                        INSERT INTO submissions (assignment_id, student_id, file_path)
                        VALUES (?,?,?)
                    ");
                    $stmtIns->execute([$assignment_id, $userId, $newName]);
                }

                $success = "Nộp bài thành công.";
            } else {
                $errors[] = "Lỗi khi lưu file.";
            }
        }
    }
}

$pageTitle = 'Nộp bài';
require_once '../includes/header.php';
?>
<h3>Nộp bài: <?= htmlspecialchars($assignment['title']) ?></h3>
<p>Môn học: <strong><?= htmlspecialchars($assignment['course_name']) ?></strong></p>
<p>Deadline: <?= htmlspecialchars($assignment['deadline']) ?></p>

<?php if ($success): ?>
  <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if ($errors): ?>
  <div class="alert alert-danger">
      <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Chọn file bài làm</label>
    <input type="file" name="file" class="form-control">
  </div>
  <button class="btn btn-primary">Nộp bài</button>
</form>
</div></body></html>
