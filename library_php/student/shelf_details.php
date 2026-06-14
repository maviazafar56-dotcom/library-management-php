<?php
require_once '../includes/db.php';
if (!isStudentLoggedIn()) redirect('login.php');

$student_db_id = $_SESSION['Student_ID'];
$student = $conn->query("SELECT * FROM students WHERE id=$student_db_id")->fetch_assoc();
$shelf_id = (int)($_GET['id'] ?? 0);
$shelf = $conn->query("SELECT * FROM shelfs WHERE id=$shelf_id")->fetch_assoc();
if (!$shelf) redirect('shelf_list.php');

// Allocate book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'])) {
    $book_id = sanitize($_POST['book_id']);
    $existing = $conn->query("SELECT id FROM records WHERE Student_ID='{$student['Student_ID']}' AND Book_ID='$book_id' AND Submission_Status='No'")->num_rows;
    if ($existing > 0) {
        setNotification('You already have this book!', 'error');
    } else {
        $book = $conn->query("SELECT * FROM books WHERE Book_ID='$book_id'")->fetch_assoc();
        if ($book && $book['Amounts'] > 0) {
            date_default_timezone_set('Asia/Karachi');
            $today   = date('d-m-Y');
            $expired = date('d-m-Y', strtotime('+15 days'));
            $conn->query("INSERT INTO records (Book_ID, Student_ID, Collection_Date, Expired_Date, Submission_Status, Submission_Date, Read_Status)
                VALUES ('$book_id','{$student['Student_ID']}','$today','$expired','No','N/A','No')");
            $conn->query("UPDATE books SET Amounts=Amounts-1 WHERE Book_ID='$book_id'");
            setNotification('Book allocated! Return within 15 days.', 'success');
        } else {
            setNotification('Book not available!', 'error');
        }
    }
    redirect("shelf_details.php?id=$shelf_id");
}

$books = $conn->query("SELECT * FROM books WHERE Shelf_ID='{$shelf['Shelf_ID']}' ORDER BY Book_Name");
$notif = getNotification();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Shelf <?= htmlspecialchars($shelf['Shelf_ID']) ?> - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f0f4f8;padding:20px}
        .back-btn{display:inline-block;margin-bottom:15px;color:#3498db;text-decoration:none;font-size:14px}
        h1{font-size:20px;color:#2c3e50;margin-bottom:5px}
        .sub{color:#7f8c8d;font-size:13px;margin-bottom:20px}
        .panel{background:white;border-radius:10px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
        table{width:100%;border-collapse:collapse}
        th{background:#f8f9fa;padding:10px;font-size:13px;text-align:left;border-bottom:2px solid #dee2e6}
        td{padding:9px 10px;font-size:13px;border-bottom:1px solid #f0f0f0}
        .btn-borrow{background:#27ae60;color:white;border:none;padding:5px 12px;border-radius:4px;font-size:12px;cursor:pointer}
        .btn-borrow:disabled{background:#95a5a6;cursor:not-allowed}
        .available{color:#27ae60;font-weight:bold}
        .unavailable{color:#e74c3c}
        .alert-s{background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px}
        .alert-e{background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px}
    </style>
</head>
<body>
<a href="shelf_list.php" class="back-btn">← Back to Shelves</a>
<h1>Shelf: <?= htmlspecialchars($shelf['Shelf_ID']) ?></h1>
<p class="sub">📍 <?= htmlspecialchars($shelf['Shelf_Location']) ?></p>
<?php if ($notif): ?>
    <div class="alert-<?= $notif['type']==='error'?'e':'s' ?>"><?= htmlspecialchars($notif['message']) ?></div>
<?php endif; ?>
<div class="panel">
    <table>
        <thead>
            <tr><th>Book ID</th><th>Book Name</th><th>Author</th><th>Category</th><th>Available</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php while ($b = $books->fetch_assoc()): 
            $already = $conn->query("SELECT id FROM records WHERE Student_ID='{$student['Student_ID']}' AND Book_ID='{$b['Book_ID']}' AND Submission_Status='No'")->num_rows > 0;
        ?>
            <tr>
                <td><?= htmlspecialchars($b['Book_ID']) ?></td>
                <td><?= htmlspecialchars($b['Book_Name']) ?></td>
                <td><?= htmlspecialchars($b['Writer_Name']) ?></td>
                <td><?= htmlspecialchars($b['Catagory']) ?></td>
                <td class="<?= $b['Amounts']>0?'available':'unavailable' ?>"><?= $b['Amounts'] ?></td>
                <td>
                    <?php if ($already): ?>
                        <span style="color:#f39c12;font-size:12px">Already borrowed</span>
                    <?php elseif ($b['Amounts'] > 0): ?>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="book_id" value="<?= htmlspecialchars($b['Book_ID']) ?>">
                            <button type="submit" class="btn-borrow"
                                onclick="return confirm('Borrow \'<?= htmlspecialchars(addslashes($b['Book_Name'])) ?>\'?')">
                                Borrow
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn-borrow" disabled>Unavailable</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
