<?php
require_once '../includes/db.php';
$page_title = 'Book Received';

// Confirm book received
if (isset($_GET['confirm'])) {
    $id = (int)$_GET['confirm'];
    $record = $conn->query("SELECT * FROM records WHERE id=$id")->fetch_assoc();
    if ($record) {
        date_default_timezone_set('Asia/Karachi');
        $today = date('d-m-Y');
        $fine  = calculateFine($record['Expired_Date'], $today, 'Yes');

        $conn->query("UPDATE records SET Submission_Status='Yes', Submission_Date='$today', Fine=$fine WHERE id=$id");

        // Restore book amount
        $conn->query("UPDATE books SET Amounts=Amounts+1 WHERE Book_ID='{$record['Book_ID']}'");

        setNotification("Book received! Fine charged: Rs.$fine", 'success');
    }
    redirect('book_received.php');
}

require_once '../includes/admin_header.php';

$orders = $conn->query("
    SELECT r.*, s.Name as Student_Name, s.Email as Student_Email, b.Book_Name, b.Writer_Name
    FROM records r
    LEFT JOIN students s ON r.Student_ID = s.Student_ID
    LEFT JOIN books b ON r.Book_ID = b.Book_ID
    WHERE r.Submission_Status='Pending'
    ORDER BY r.id DESC
");
?>

<h1 class="page-title">Book Received (Pending Returns)</h1>

<div class="glass-panel">
    <table class="table table-striped" id="dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Book</th>
                <th>Book ID</th>
                <th>Issued</th>
                <th>Expired</th>
                <th>Return Request</th>
                <th>Fine (estimated)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = $orders->fetch_assoc()):
            $fine = calculateFine($row['Expired_Date'], $row['Submission_Date'], 'Pending');
        ?>
            <tr>
                <td><?= $i++ ?></td>
                <td>
                    <?= htmlspecialchars($row['Student_Name']) ?><br>
                    <small style="color:#7f8c8d"><?= htmlspecialchars($row['Student_ID']) ?></small>
                </td>
                <td><?= htmlspecialchars($row['Book_Name']) ?></td>
                <td><?= htmlspecialchars($row['Book_ID']) ?></td>
                <td><?= htmlspecialchars($row['Collection_Date']) ?></td>
                <td><?= htmlspecialchars($row['Expired_Date']) ?></td>
                <td><?= htmlspecialchars($row['Submission_Date']) ?></td>
                <td style="color:<?= $fine > 0 ? '#e74c3c' : '#27ae60' ?>;font-weight:bold">
                    Rs. <?= $fine ?>
                </td>
                <td>
                    <a href="?confirm=<?= $row['id'] ?>" class="btn-success"
                       onclick="return confirm('Confirm book received?')">✓ Confirm</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
