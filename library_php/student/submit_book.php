<?php
require_once '../includes/db.php';
if (!isStudentLoggedIn()) redirect('login.php');

$student_db_id = $_SESSION['Student_ID'];
$student = $conn->query("SELECT * FROM students WHERE id=$student_db_id")->fetch_assoc();
$record_id = (int)($_GET['id'] ?? 0);

if ($record_id) {
    $record = $conn->query("SELECT * FROM records WHERE id=$record_id")->fetch_assoc();
    if ($record && $record['Student_ID'] === $student['Student_ID']) {
        date_default_timezone_set('Asia/Karachi');
        $today = date('d-m-Y');
        $conn->query("UPDATE records SET Submission_Status='Pending', Submission_Date='$today' WHERE id=$record_id");
        setNotification('Book return request sent! Waiting for admin confirmation.', 'success');
    } else {
        setNotification('Invalid request!', 'error');
    }
}
redirect('dashboard.php');
?>
