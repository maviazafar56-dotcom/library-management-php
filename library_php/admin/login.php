<?php
require_once '../includes/db.php';

if (isAdminLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE Email=? OR Username=? LIMIT 1");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['Password'])) {
        $_SESSION['Admin_ID'] = $admin['id'];
        redirect('dashboard.php');
    } else {
        $error = 'Wrong email/username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #2c3e50, #3498db); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; border-radius: 12px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 15px 35px rgba(0,0,0,.3); }
        .login-card h2 { text-align: center; color: #2c3e50; margin-bottom: 5px; }
        .login-card p.sub { text-align: center; color: #7f8c8d; font-size: 13px; margin-bottom: 25px; }
        .form-control { border-radius: 8px; padding: 10px 14px; border: 1px solid #ddd; }
        .btn-login { width: 100%; background: #3498db; color: white; border: none; padding: 11px; border-radius: 8px; font-size: 15px; cursor: pointer; margin-top: 5px; }
        .btn-login:hover { background: #2980b9; }
        .alert-error { background: #fde8e8; color: #c0392b; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .links { text-align: center; margin-top: 15px; font-size: 13px; }
        .links a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
<div class="login-card">
    <h2>📚 Library</h2>
    <p class="sub">Admin Panel Login</p>
    <?php if ($error): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Email or Username</label>
            <input type="text" name="email" class="form-control" required placeholder="Enter email or username">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Enter password">
        </div>
        <button type="submit" class="btn-login">Log In</button>
    </form>
    <div class="links">
        <a href="forget_password.php">Forgot Password?</a> &nbsp;|&nbsp;
        <a href="signup.php">Create Admin Account</a><br>
        <a href="../student/login.php" style="color:#27ae60;margin-top:8px;display:block">Go to Student Panel →</a>
    </div>
</div>
</body>
</html>
