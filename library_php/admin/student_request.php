<?php
require_once '../includes/db.php';
$page_title = 'Student Requests';

// Approve action
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
    if ($student) {
        $conn->query("UPDATE students SET Verify='Approve' WHERE id=$id");
        setNotification('Student approved successfully!', 'success');
    }
    redirect('student_request.php');
}

// Reject action
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $conn->query("DELETE FROM students WHERE id=$id AND Verify IN ('Pending','Panding')");
    setNotification('Student rejected and removed.', 'error');
    redirect('student_request.php');
}

require_once '../includes/admin_header.php';

$students = $conn->query("SELECT * FROM students WHERE Verify IN ('Pending','Panding') ORDER BY id DESC");
?>

<h1 class="page-title">Student Requests</h1>

<div class="glass-panel">
    <table class="table table-striped" id="dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Session</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while ($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td>
                    <img src="../<?= htmlspecialchars($row['Image']) ?>"
                         onerror="this.src='https://via.placeholder.com/40'"
                         style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                </td>
                <td><?= htmlspecialchars($row['Student_ID']) ?></td>
                <td><?= htmlspecialchars($row['Name']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['Session']) ?></td>
                <td>
                    <a href="?approve=<?= $row['id'] ?>" class="btn-success"
                       onclick="return confirm('Approve this student?')">✓ Approve</a>
                    &nbsp;
                    <a href="?reject=<?= $row['id'] ?>" class="btn-danger"
                       onclick="return confirm('Reject and delete this student?')">✗ Reject</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
