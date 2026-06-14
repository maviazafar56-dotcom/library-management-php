<?php
require_once '../includes/db.php';
if (isStudentLoggedIn()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['code']);
    $verify_id = $_SESSION['verify_student_id'] ?? null;
    $stored_code = $_SESSION['verify_code'] ?? null;

    if ($code == $stored_code && $verify_id) {
        $conn->query("UPDATE students SET Verify='Pending' WHERE id=$verify_id");
        unset($_SESSION['verify_student_id'], $_SESSION['verify_code'], $_SESSION['demo_code']);
        setNotification('Email verified! Wait for admin approval before logging in.', 'success');
        redirect('login.php');
    } else {
        $error = 'Invalid verification code!';
    }
}

$demo_code = $_SESSION['demo_code'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Verify Email - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(135deg,#1a252f,#2980b9);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .card{background:white;border-radius:12px;padding:35px;width:100%;max-width:380px;box-shadow:0 15px 35px rgba(0,0,0,.3);border:none;text-align:center}
        h2{color:#2c3e50;margin-bottom:8px}
        p.sub{color:#7f8c8d;font-size:13px;margin-bottom:20px}
        input{width:100%;padding:12px;font-size:22px;text-align:center;border:2px solid #ddd;border-radius:8px;letter-spacing:10px;margin-bottom:10px}
        .btn-verify{width:100%;background:#27ae60;color:white;border:none;padding:11px;border-radius:8px;font-size:15px;cursor:pointer}
        .alert-danger{background:#fde8e8;color:#c0392b;padding:10px;border-radius:6px;margin-bottom:15px;font-size:14px}
        .demo-note{background:#fff3cd;color:#856404;padding:10px;border-radius:6px;margin-bottom:15px;font-size:13px}
    </style>
</head>
<body>
<div class="card">
    <h2>✉️ Verify Email</h2>
    <p class="sub">Enter the 4-digit code sent to your email</p>
    <?php if ($demo_code): ?>
        <div class="demo-note">
            <strong>Demo mode:</strong> Your code is <strong><?= $demo_code ?></strong><br>
            <small>(In production, this is sent via email)</small>
        </div>
    <?php endif; ?>
    <?php if ($error): ?><div class="alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <input type="text" name="code" maxlength="4" required placeholder="0000" autofocus>
        <button type="submit" class="btn-verify">Verify</button>
    </form>
    <p style="margin-top:15px;font-size:13px"><a href="signup.php">← Back to Signup</a></p>
</div>
</body>
</html>
