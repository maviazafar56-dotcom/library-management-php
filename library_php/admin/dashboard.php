<?php
require_once '../includes/db.php';
$page_title = 'Dashboard';
require_once '../includes/admin_header.php';

// Stats
$total_students = $conn->query("SELECT COUNT(*) as c FROM students WHERE Verify='Approve'")->fetch_assoc()['c'];
$total_books    = $conn->query("SELECT SUM(Amounts) as c FROM books")->fetch_assoc()['c'] ?? 0;
$total_shelves  = $conn->query("SELECT COUNT(*) as c FROM shelfs")->fetch_assoc()['c'];
$total_issued   = $conn->query("SELECT COUNT(*) as c FROM records WHERE Submission_Status='No'")->fetch_assoc()['c'];
$total_fine     = $conn->query("SELECT SUM(Fine) as c FROM records")->fetch_assoc()['c'] ?? 0;

// Recent issues (last 10)
$recent = $conn->query("
    SELECT r.*, b.Book_Name
    FROM records r
    LEFT JOIN books b ON r.Book_ID = b.Book_ID
    WHERE r.Submission_Status='No'
    ORDER BY r.id DESC
    LIMIT 10
");
?>

<h1 class="page-title">Admin Dashboard</h1>

<div class="card-stats">
    <div class="stat-card" style="border-color:#3498db">
        <h5>Total Students</h5>
        <h2><?= $total_students ?></h2>
    </div>
    <div class="stat-card" style="border-color:#27ae60">
        <h5>Total Books</h5>
        <h2><?= $total_books ?></h2>
    </div>
    <div class="stat-card" style="border-color:#9b59b6">
        <h5>Total Shelves</h5>
        <h2><?= $total_shelves ?></h2>
    </div>
    <div class="stat-card" style="border-color:#f39c12">
        <h5>Active Issues</h5>
        <h2><?= $total_issued ?></h2>
    </div>
    <div class="stat-card" style="border-color:#e74c3c">
        <h5 style="color:#e74c3c">Total Fines</h5>
        <h2 style="color:#e74c3c">Rs. <?= $total_fine ?></h2>
    </div>
</div>

<div class="glass-panel">
    <h3 style="color:#2c3e50;margin-bottom:15px"><i class="fas fa-history"></i> Recent Book Issues</h3>
    <div class="table-responsive">
        <table class="table table-striped" id="dataTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>Book ID</th>
                    <th>Book Name</th>
                    <th>Collection Date</th>
                    <th>Expired Date</th>
                    <th>Fine</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 1; while ($row = $recent->fetch_assoc()): 
                $fine = calculateFine($row['Expired_Date'], null, 'No');
            ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['Student_ID']) ?></td>
                    <td><?= htmlspecialchars($row['Book_ID']) ?></td>
                    <td><?= htmlspecialchars($row['Book_Name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['Collection_Date']) ?></td>
                    <td><?= htmlspecialchars($row['Expired_Date']) ?></td>
                    <td style="color:<?= $fine > 0 ? '#e74c3c' : 'inherit' ?>;font-weight:bold">
                        Rs. <?= $fine ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
