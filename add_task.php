<?php
require_once 'includes/auth.php';
require_login();

if ($_POST) {
    global $pdo;
    $title = trim($_POST['title']);
    $description = $_POST['description'] ?: null;
    $due_date = $_POST['due_date'] ?: null;
    $status = $_POST['status'] ?? 'pending';

    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $title, $description, $due_date, $status]);

    header('Location: index.php');
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<h2>Thêm công việc mới</h2>
<form method="post">
    <div class="mb-3">
        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Ngày hết hạn</label>
        <input type="date" name="due_date" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="pending">Đang chờ</option>
            <option value="in_progress">Đang làm</option>
            <option value="completed">Hoàn thành</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Lưu</button>
    <a href="index.php" class="btn btn-secondary">Hủy</a>
</form>
<?php include 'includes/footer.php'; ?>