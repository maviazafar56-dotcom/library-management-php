<?php
require_once '../includes/db.php';

if (isStudentLoggedIn()) redirect('dashboard.php');

$error = '';
$success = '';

if (isset($_SESSION['notification'])) {
    $n = getNotification();
    if ($n['type'] === 'success') $success = $n['message'];
    else $error = $n['message'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM students WHERE (Email=? OR Username=?) LIMIT 1");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();

    if ($student && password_verify($password, $student['Password'])) {
        if ($student['Verify'] === 'No') {
            $error = 'Please verify your email first.';
        } elseif (in_array($student['Verify'], ['Pending', 'Panding'])) {
            $error = 'Your account is pending admin approval.';
        } else {
            $_SESSION['Student_ID'] = $student['id'];
            redirect('dashboard.php');
        }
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
    <title>Student Login - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a252f, #2980b9); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border-radius: 14px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 20px 40px rgba(0,0,0,.3); border: none; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 5px; }
        .sub { text-align: center; color: #7f8c8d; font-size: 13px; margin-bottom: 25px; }
        .form-control { border-radius: 8px; padding: 10px 14px; }
        .btn-login { width: 100%; background: #2980b9; color: white; border: none; padding: 11px; border-radius: 8px; font-size: 15px; cursor: pointer; }
        .btn-login:hover { background: #2471a3; }
        .alert { padding: 10px; border-radius: 6px; font-size: 14px; margin-bottom: 15px; }
        .alert-danger { background: #fde8e8; color: #c0392b; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .links { text-align: center; margin-top: 15px; font-size: 13px; }
        .links a { color: #2980b9; text-decoration: none; }
    </style>
</head>
<body>
<div class="card">
    <h2>📚 Library</h2>
    <p class="sub">Student Login</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email or Username</label>
            <input type="text" name="email" class="form-control" required placeholder="Enter email or username">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Enter password">
        </div>
        <button type="submit" class="btn-login">Log In</button>
    </form>
    <div class="links">
        <a href="signup.php">Create Account</a> &nbsp;|&nbsp;
        <a href="forget_password.php">Forgot Password?</a><br>
        <a href="../admin/login.php" style="color:#7f8c8d;display:block;margin-top:8px">Admin Panel →</a>
    </div>
</div>
</body>
</html>
