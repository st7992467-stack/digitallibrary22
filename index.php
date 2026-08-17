<?php
require_once __DIR__ . '/config/config.php';
if (auth()) redirect(auth()['role'] . '/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        login_user($user);
        audit($pdo, 'LOGIN', 'User logged in');
        redirect($user['role'] . '/dashboard.php');
    }
    $error = 'Invalid email or password.';
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - <?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-bg">
<div class="container">
<div class="row justify-content-center align-items-center min-vh-100">
<div class="col-md-5 col-lg-4">
<div class="card shadow-lg border-0">
<div class="card-body p-4">
<div class="text-center mb-4"><i class="bi bi-book-half display-4 text-primary"></i><h3 class="fw-bold">Digital Library</h3><p class="text-muted">Management System</p></div>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required autofocus></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
<button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
</form>
<hr>
<div class="text-center mt-3">
    Don't have an account?
    <a href="register.php">Register as Student</a>
</div>
</div></div></div></div></div>
</body></html>
