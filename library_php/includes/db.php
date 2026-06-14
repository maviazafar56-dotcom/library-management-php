<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");

// Session start (ek baar)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function redirect($url) {
    header("Location: $url");
    exit();
}

function isAdminLoggedIn() {
    return isset($_SESSION['Admin_ID']) && !empty($_SESSION['Admin_ID']);
}

function isStudentLoggedIn() {
    return isset($_SESSION['Student_ID']) && !empty($_SESSION['Student_ID']);
}

function setNotification($message, $type = 'success') {
    $_SESSION['notification'] = ['message' => $message, 'type' => $type];
}

function getNotification() {
    if (isset($_SESSION['notification'])) {
        $n = $_SESSION['notification'];
        unset($_SESSION['notification']);
        return $n;
    }
    return null;
}

function calculateFine($expired_date, $submission_date = null, $status = 'No') {
    if ($status === 'Yes' && $submission_date) {
        $returnTs = strtotime($submission_date);
    } else {
        $returnTs = time();
    }
    $expiredTs = strtotime($expired_date);
    if ($expiredTs && $returnTs > $expiredTs) {
        $diff = $returnTs - $expiredTs;
        $days = ceil($diff / (60 * 60 * 24));
        return $days * 10;
    }
    return 0;
}

function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}
?>
