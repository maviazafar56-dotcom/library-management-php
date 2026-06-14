<?php
require_once '../includes/db.php';
if (!isStudentLoggedIn()) redirect('login.php');

$student_id = $_SESSION['Student_ID'];
$student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();
$shelves = $conn->query("SELECT s.*, COUNT(b.id) as book_count, SUM(b.Amounts) as total_books
    FROM shelfs s LEFT JOIN books b ON s.Shelf_ID = b.Shelf_ID
    GROUP BY s.id ORDER BY s.Shelf_ID");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Shelf List - Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f0f4f8;padding:20px}
        .back-btn{display:inline-block;margin-bottom:18px;color:#3498db;text-decoration:none;font-size:14px}
        h1{font-size:20px;color:#2c3e50;margin-bottom:20px}
        .shelf-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:15px}
        .shelf-card{background:white;border-radius:10px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,.08);border-top:4px solid #3498db;text-decoration:none;color:inherit;display:block;transition:.2s}
        .shelf-card:hover{transform:translateY(-3px);box-shadow:0 5px 15px rgba(0,0,0,.12)}
        .shelf-id{font-size:18px;font-weight:bold;color:#2c3e50}
        .shelf-loc{color:#7f8c8d;font-size:13px;margin:5px 0}
        .shelf-count{font-size:12px;color:#27ae60;background:#eafaf1;padding:3px 8px;border-radius:10px;display:inline-block}
    </style>
</head>
<body>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
<h1>📚 Library Shelves</h1>
<div class="shelf-grid">
<?php while ($s = $shelves->fetch_assoc()): ?>
    <a href="shelf_details.php?id=<?= $s['id'] ?>" class="shelf-card">
        <div class="shelf-id">Shelf <?= htmlspecialchars($s['Shelf_ID']) ?></div>
        <div class="shelf-loc">📍 <?= htmlspecialchars($s['Shelf_Location']) ?></div>
        <span class="shelf-count"><?= (int)$s['total_books'] ?> books available</span>
    </a>
<?php endwhile; ?>
</div>
</body>
</html>
