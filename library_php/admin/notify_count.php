<?php
require_once '../includes/db.php';
if (!isAdminLoggedIn()) { echo ''; exit; }
$count = $conn->query("SELECT COUNT(*) as c FROM students WHERE Verify IN ('Pending','Panding') AND Read_Status='No'")->fetch_assoc()['c'];
echo $count > 0 ? $count : '';
?>
