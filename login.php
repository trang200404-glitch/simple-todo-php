<?php
require_once 'includes/auth.php';

$message = '';
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (login($username, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $message = "Sai tên đăng nhập hoặc mật khẩu.";
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Đăng nhập</div>
            <div class="card-body">
                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
                <?php endif; ?>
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
                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>
                <p class="mt-3 text-center">
                    Chưa có tài khoản? <a href="register.php">Đăng ký</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>