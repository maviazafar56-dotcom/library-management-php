<?php
require_once '../includes/db.php';
if (!isStudentLoggedIn()) { echo ''; exit; }
$sid = $_SESSION['Student_ID'];
$student = $conn->query("SELECT * FROM students WHERE id=$sid")->fetch_assoc();
$today = time();
$records = $conn->query("SELECT Expired_Date FROM records WHERE Student_ID='{$student['Student_ID']}' AND Submission_Status='No' AND Read_Status='No'");
$count = 0;
while ($r = $records->fetch_assoc()) {
    if (strtotime($r['Expired_Date']) <= $today) $count++;
}
echo $count > 0 ? $count : '';
?>
