<?php
require_once 'includes/auth.php';
require_login();

global $pdo;
$user_id = $_SESSION['user_id'];

$status_filter = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'due_date';

$valid_status = ['pending', 'in_progress', 'completed'];
$status_filter = in_array($status_filter, $valid_status) ? $status_filter : '';

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

$sql .= match($sort) {
    'title' => " ORDER BY title",
    'created_at' => " ORDER BY created_at DESC",
    default => " ORDER BY due_date ASC, created_at ASC"
};

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Công việc của bạn</h2>
    <a href="add_task.php" class="btn btn-success">+ Thêm công việc</a>
</div>

<!-- Bộ lọc -->
<form method="get" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="status" class="form-select">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" <?= $status_filter=='pending'?'selected':'' ?>>Đang chờ</option>
            <option value="in_progress" <?= $status_filter=='in_progress'?'selected':'' ?>>Đang làm</option>
            <option value="completed" <?= $status_filter=='completed'?'selected':'' ?>>Hoàn thành</option>
        </select>
    </div>
    <div class="col-auto">
        <select name="sort" class="form-select">
            <option value="due_date" <?= $sort=='due_date'?'selected':'' ?>>Ngày hết hạn</option>
            <option value="title" <?= $sort=='title'?'selected':'' ?>>Tiêu đề</option>
            <option value="created_at" <?= $sort=='created_at'?'selected':'' ?>>Ngày tạo</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Lọc</button>
    </div>
</form>

<!-- Danh sách -->
<div class="row">
    <?php if (empty($tasks)): ?>
        <p class="text-center text-muted">Chưa có công việc nào.</p>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="col-md-6 mb-3">
                <div class="card <?= $task['status']=='completed'?'border-success':'' ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($task['title']) ?></h5>
                        <?php if ($task['description']): ?>
                            <p class="card-text"><?= nl2br(htmlspecialchars($task['description'])) ?></p>
                        <?php endif; ?>
                        <?php if ($task['due_date']): ?>
                            <p><strong>Hết hạn:</strong> <?= $task['due_date'] ?></p>
                        <?php endif; ?>
                        <p>
                            <span class="badge bg-<?= $task['status']=='completed'?'success':($task['status']=='in_progress'?'warning':'secondary') ?>">
                                <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                            </span>
                        </p>
                        <div class="btn-group">
                            <a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa công việc này?')">Xóa</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>