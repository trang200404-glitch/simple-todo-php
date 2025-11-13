<?php
require_once 'includes/auth.php';

$message = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']) ?: null;

    if (register($username, $password, $email)) {
        header('Location: login.php?registered=1');
        exit;
    } else {
        $message = "Đăng ký thất bại. Tên đăng nhập hoặc email đã tồn tại.";
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Đăng ký tài khoản</div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-danger"><?= $message ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (tùy chọn)</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
                </form>
                <p class="mt-3 text-center">
                    Đã có tài khoản? <a href="login.php">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>