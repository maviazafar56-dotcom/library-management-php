<?php
require_once '../includes/db.php';
if (isStudentLoggedIn()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = sanitize($_POST['name']);
    $student_id = sanitize($_POST['student_id']);
    $session    = sanitize($_POST['session']);
    $contact    = sanitize($_POST['contact']);
    $email      = sanitize($_POST['email']);
    $username   = sanitize($_POST['username']);
    $password   = $_POST['password'];
    $confirm    = $_POST['confirm_password'];

    // Validations
    if ($password !== $confirm) {
        $error = 'Passwords do not match!';
    } elseif ($conn->query("SELECT id FROM students WHERE Student_ID='$student_id'")->num_rows > 0) {
        $error = 'Student ID already registered!';
    } elseif ($conn->query("SELECT id FROM students WHERE Email='$email'")->num_rows > 0) {
        $error = 'Email already registered!';
    } elseif ($conn->query("SELECT id FROM students WHERE Username='$username'")->num_rows > 0) {
        $error = 'Username already taken!';
    } else {
        // Image upload
        $image_url = 'images/default_student.png';
        if (isset($_FILES['picture']) && $_FILES['picture']['error'] === 0) {
            $upload_dir = '../public/image/' . $student_id . '/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $ext       = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
            $filename  = hexdec(uniqid()) . '.' . $ext;
            $image_url = 'public/image/' . $student_id . '/' . $filename;
            move_uploaded_file($_FILES['picture']['tmp_name'], '../' . $image_url);
        }

        $hashed   = password_hash($password, PASSWORD_DEFAULT);
        $code     = rand(1000, 9999);
        $conn->query("INSERT INTO students
            (Student_ID, Name, Session, Contact_no, Email, Username, Password, Image, Verify, Confirmation_Code, Read_Status)
            VALUES ('$student_id','$name','$session','$contact','$email','$username','$hashed','$image_url','No','$code','No')");
        $new_id = $conn->insert_id;

        // Store for verification
        $_SESSION['verify_student_id'] = $new_id;
        $_SESSION['verify_code']       = $code;

        // In production: send email with $code
        // For demo: show code on page (remove in production)
        $_SESSION['demo_code'] = $code;
        redirect('../student/verify_email.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Signup - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; min-height: 100vh; padding: 30px 15px; }
        .card { max-width: 520px; margin: 0 auto; border-radius: 12px; padding: 35px; box-shadow: 0 5px 20px rgba(0,0,0,.1); border: none; }
        h2 { color: #2c3e50; margin-bottom: 20px; }
        .form-control { border-radius: 7px; }
        .btn-signup { background: #27ae60; color: white; border: none; width: 100%; padding: 11px; border-radius: 8px; font-size: 15px; cursor: pointer; }
        .alert-danger { background: #fde8e8; color: #c0392b; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="card">
    <h2>📚 Student Registration</h2>
    <?php if ($error): ?><div class="alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" required placeholder="Your name">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Student ID</label>
                <input type="text" name="student_id" class="form-control" required placeholder="e.g. FA23-BSE-001">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Session</label>
                <input type="text" name="session" class="form-control" required placeholder="e.g. Fall 2023">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Contact</label>
                <input type="text" name="contact" class="form-control" required placeholder="Phone number">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="Your email">
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required placeholder="Choose username">
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="picture" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn-signup">Create Account</button>
        <p style="text-align:center;margin-top:15px;font-size:13px">Already have account? <a href="login.php">Login</a></p>
    </form>
</div>
</body>
</html>
