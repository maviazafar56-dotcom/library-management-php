<?php
require_once '../includes/db.php';
if (!isStudentLoggedIn()) redirect('login.php');

$student_id = $_SESSION['Student_ID'];
$student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();

$page_title = 'My Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body { background: #f0f4f8; display: flex; }
        .sidebar { width: 220px; min-height: 100vh; background: #1a252f; color: white; flex-shrink: 0; }
        .sidebar .user-area { padding: 20px 15px; text-align: center; border-bottom: 1px solid #2c3e50; }
        .sidebar .user-area img { width: 65px; height: 65px; border-radius: 50%; object-fit: cover; border: 3px solid #3498db; }
        .sidebar .user-area p { color: #ecf0f1; margin: 8px 0 0; font-size: 14px; font-weight: bold; }
        .sidebar ul { list-style: none; padding: 10px 0; margin: 0; }
        .sidebar ul li a { display: block; padding: 10px 18px; color: #bdc3c7; text-decoration: none; font-size: 13px; transition: .2s; }
        .sidebar ul li a:hover { background: #3498db; color: white; }
        .sidebar ul li a i { width: 18px; margin-right: 7px; }
        #notify_num { background: #e74c3c; color: white; border-radius: 50%; padding: 1px 5px; font-size: 11px; margin-left: 4px; }
        .content { flex: 1; padding: 25px; }
        .page-title { font-size: 20px; font-weight: bold; color: #2c3e50; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #3498db; }
        .card-stats { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 20px; }
        .stat-box { background: white; border-radius: 8px; padding: 16px 20px; flex: 1; min-width: 130px; box-shadow: 0 2px 6px rgba(0,0,0,.07); border-left: 4px solid #3498db; }
        .stat-box h5 { font-size: 12px; color: #7f8c8d; margin: 0 0 5px; }
        .stat-box h2 { font-size: 26px; font-weight: bold; color: #2c3e50; margin: 0; }
        .glass-panel { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.07); }
        .alert-s { background: #d4edda; color: #155724; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #c3e6cb; }
        .alert-e { background: #f8d7da; color: #721c24; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #f5c6cb; }
        .btn-sm { padding: 4px 10px; font-size: 12px; border-radius: 4px; text-decoration: none; display: inline-block; cursor: pointer; border: none; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-success { background: #27ae60; color: white; }
        .btn-info { background: #3498db; color: white; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f8f9fa; font-size: 13px; padding: 10px; text-align: left; border-bottom: 2px solid #dee2e6; }
        table td { padding: 9px 10px; font-size: 13px; border-bottom: 1px solid #f0f0f0; }
        table tr:hover td { background: #f9f9f9; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="user-area">
        <img src="../<?= htmlspecialchars($student['Image']) ?>"
             onerror="this.src='https://via.placeholder.com/65'"
             alt="Profile">
        <p><?= htmlspecialchars($student['Name']) ?></p>
        <small style="color:#7f8c8d"><?= htmlspecialchars($student['Student_ID']) ?></small>
    </div>
    <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="shelf_list.php"><i class="fas fa-archive"></i> Shelf List</a></li>
        <li><a href="books.php"><i class="fas fa-book"></i> All Books</a></li>
        <li><a href="my_collection.php"><i class="fas fa-bookmark"></i> My Collection</a></li>
        <li><a href="my_submission.php"><i class="fas fa-check-circle"></i> My Submissions</a></li>
        <li><a href="notification.php"><i class="fas fa-bell"></i> Notifications
            <span id="notify_num"></span></a></li>
        <li><a href="edit_info.php"><i class="fas fa-user-edit"></i> Edit Profile</a></li>
        <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<div class="content">
<?php
$notif = getNotification();
if ($notif): ?>
    <div class="alert-<?= $notif['type'] === 'error' ? 'e' : 's' ?>">
        <?= htmlspecialchars($notif['message']) ?>
    </div>
<?php endif; ?>

<h1 class="page-title">Welcome, <?= htmlspecialchars($student['Name']) ?>!</h1>

<?php
$books_borrowed = $conn->query("SELECT COUNT(*) as c FROM records WHERE Student_ID='{$student['Student_ID']}' AND Submission_Status='No'")->fetch_assoc()['c'];
$books_returned = $conn->query("SELECT COUNT(*) as c FROM records WHERE Student_ID='{$student['Student_ID']}' AND Submission_Status='Yes'")->fetch_assoc()['c'];
$total_fine_student = $conn->query("SELECT SUM(Fine) as c FROM records WHERE Student_ID='{$student['Student_ID']}'")->fetch_assoc()['c'] ?? 0;
?>
<div class="card-stats">
    <div class="stat-box" style="border-color:#3498db">
        <h5>Books Borrowed</h5>
        <h2><?= $books_borrowed ?></h2>
    </div>
    <div class="stat-box" style="border-color:#27ae60">
        <h5>Books Returned</h5>
        <h2><?= $books_returned ?></h2>
    </div>
    <div class="stat-box" style="border-color:#e74c3c">
        <h5>Total Fine</h5>
        <h2 style="color:#e74c3c">Rs. <?= $total_fine_student ?></h2>
    </div>
</div>

<div class="glass-panel">
    <h3 style="font-size:16px;margin-bottom:15px;color:#2c3e50"><i class="fas fa-book-open"></i> Currently Borrowed Books</h3>
    <?php
    $collection = $conn->query("
        SELECT r.*, b.Book_Name, b.Writer_Name, b.Catagory
        FROM records r
        LEFT JOIN books b ON r.Book_ID = b.Book_ID
        WHERE r.Student_ID='{$student['Student_ID']}' AND r.Submission_Status='No'
        ORDER BY r.id DESC
    ");
    ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Category</th>
                <th>Issued</th>
                <th>Expiry</th>
                <th>Fine</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = $collection->fetch_assoc()):
            $fine = calculateFine($row['Expired_Date']);
            $is_expired = strtotime($row['Expired_Date']) < time();
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['Book_Name']) ?></td>
                <td><?= htmlspecialchars($row['Writer_Name']) ?></td>
                <td><?= htmlspecialchars($row['Catagory']) ?></td>
                <td><?= htmlspecialchars($row['Collection_Date']) ?></td>
                <td style="color:<?= $is_expired ? '#e74c3c' : '#27ae60' ?>">
                    <?= htmlspecialchars($row['Expired_Date']) ?>
                    <?php if ($is_expired): ?> <span style="font-size:11px">(Overdue)</span><?php endif; ?>
                </td>
                <td style="color:<?= $fine > 0 ? '#e74c3c' : 'inherit' ?>;font-weight:bold">
                    Rs. <?= $fine ?>
                </td>
                <td>
                    <a href="submit_book.php?id=<?= $row['id'] ?>"
                       class="btn-sm btn-danger"
                       onclick="return confirm('Request to return this book?')">Return</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>

<script>
function loadNotify() {
    setInterval(function() {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (this.readyState==4 && this.status==200) {
                document.getElementById('notify_num').innerHTML = this.responseText;
            }
        };
        xhr.open('GET', 'notify_count.php', true);
        xhr.send();
    }, 3000);
}
loadNotify();
</script>
</body>
</html>
