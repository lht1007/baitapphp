<?php
require_once '../includes/auth.php';
requireRole('teacher');
require_once '../includes/db.php';

$teacherId = $_SESSION['user']['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['course_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = "Tên môn không được rỗng.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO courses (course_name, description, created_by)
            VALUES (?,?,?)
        ");
        $stmt->execute([$name, $desc, $teacherId]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE created_by = ?");
$stmt->execute([$teacherId]);
$courses = $stmt->fetchAll();

$pageTitle = 'Quản lý môn học';
require_once '../includes/header.php';
?>

<!-- Tiêu đề trang + mô tả nhỏ -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Quản lý môn học</h3>
        <p class="text-muted mb-0">Thêm mới và quản lý các môn học do bạn phụ trách.</p>
    </div>
</div>

<?php if ($errors): ?>
  <div class="alert alert-danger shadow-sm">
      <?php foreach ($errors as $e) echo "<div>$e</div>"; ?>
  </div>
<?php endif; ?>

<!-- CARD: Form thêm môn học -->
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-primary text-white">
        <strong>Thêm môn học mới</strong>
    </div>
    <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Tên môn <span class="text-danger">*</span></label>
            <input type="text" name="course_name" class="form-control" placeholder="Ví dụ: Lập trình PHP cơ bản">
          </div>
          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"
                      placeholder="Mô tả ngắn gọn về nội dung môn học"></textarea>
          </div>
          <button class="btn btn-primary">
              <i class="bi bi-plus-circle"></i> Thêm môn học
          </button>
        </form>
    </div>
</div>

<!-- CARD: Danh sách môn học -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Danh sách môn học</strong>
        <span class="badge bg-secondary">
            Tổng: <?= count($courses) ?>
        </span>
    </div>
    <div class="card-body p-0">
        <?php if (!$courses): ?>
            <p class="p-3 mb-0 text-muted">Chưa có môn học nào. Hãy thêm môn học mới ở phía trên.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th style="width:70px;">ID</th>
                      <th>Tên môn</th>
                      <th style="width:40%;">Mô tả</th>
                      <th style="width:170px;">Ngày tạo</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($courses as $c): ?>
                      <tr>
                        <td class="text-muted">#<?= $c['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($c['course_name']) ?></strong>
                        </td>
                        <td><?= nl2br(htmlspecialchars($c['description'] ?? '')) ?></td>
                        <td>
                            <span class="badge bg-light text-muted">
                                <?= $c['created_at'] ?>
                            </span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</div></body></html>
