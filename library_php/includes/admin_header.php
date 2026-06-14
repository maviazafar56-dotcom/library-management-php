<?php
// Admin layout header - include at top of every admin page
// Usage: include 'includes/admin_layout.php'; ... content ... include 'includes/admin_footer.php';
if (!isAdminLoggedIn()) {
    redirect('../admin/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Admin Panel') ?> - Library</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; }
        .sidebar { width: 230px; min-height: 100vh; background: #2c3e50; color: white; flex-shrink: 0; }
        .sidebar .user-info { padding: 20px 15px; text-align: center; border-bottom: 1px solid #3d5166; }
        .sidebar .user-info img { width: 70px; height: 70px; border-radius: 50%; border: 3px solid #fff; }
        .sidebar .user-info p { color: #ecf0f1; margin: 8px 0 0; font-size: 16px; font-weight: bold; }
        .sidebar ul { list-style: none; padding: 10px 0; }
        .sidebar ul li a { display: block; padding: 10px 20px; color: #bdc3c7; text-decoration: none; font-size: 14px; transition: all .2s; }
        .sidebar ul li a:hover, .sidebar ul li.active > a { background: #3498db; color: white; }
        .sidebar ul li a i { width: 18px; margin-right: 8px; }
        .sidebar .sub-menu { background: #243342; padding: 0; display: none; }
        .sidebar .sub-menu.open { display: block; }
        .sidebar .sub-menu li a { padding: 8px 20px 8px 40px; font-size: 13px; }
        .sidebar .has-sub > a::after { content: ' ▾'; font-size: 11px; }
        .content { flex: 1; padding: 25px; min-height: 100vh; }
        .page-title { font-size: 22px; font-weight: bold; color: #2c3e50; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #3498db; }
        .card-stats { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px; }
        .stat-card { background: white; border-radius: 8px; padding: 18px 22px; flex: 1; min-width: 140px; box-shadow: 0 2px 6px rgba(0,0,0,.08); border-left: 4px solid #3498db; }
        .stat-card h5 { font-size: 13px; color: #7f8c8d; margin-bottom: 5px; }
        .stat-card h2 { font-size: 28px; font-weight: bold; color: #2c3e50; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #f5c6cb; }
        table { width: 100%; }
        .table th { background: #f8f9fa; font-size: 13px; }
        .glass-panel { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        input[type=text], input[type=email], input[type=password], input[type=number], select, textarea {
            width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; margin-bottom: 10px;
        }
        .form-group label { font-weight: bold; font-size: 13px; color: #555; margin-bottom: 4px; display: block; }
        .btn-primary { background: #3498db; color: white; border: none; padding: 9px 20px; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .btn-primary:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px; }
        .btn-success { background: #27ae60; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px; text-decoration: none; }
        .badge-warning { background: #f39c12; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px; }
        .badge-success { background: #27ae60; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px; }
        .badge-danger { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 10px; font-size: 11px; }
        #notify_number { background: #e74c3c; color: white; border-radius: 50%; padding: 1px 6px; font-size: 11px; margin-left: 5px; }
    </style>
</head>
<body>
<nav class="sidebar">
    <div class="user-info">
        <img src="../images/admin.png" alt="Admin" onerror="this.src='https://via.placeholder.com/70'">
        <p>Admin</p>
        <small style="color:#95a5a6">Library System</small>
    </div>
    <ul>
        <li class="<?= ($page_title ?? '') == 'Dashboard' ? 'active' : '' ?>">
            <a href="../admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li>
            <a href="../admin/notification.php"><i class="fas fa-bell"></i> Notification
                <span id="notify_number"></span>
            </a>
        </li>
        <li class="has-sub">
            <a href="#" onclick="toggleSub('book-sub'); return false;"><i class="fas fa-book-open"></i> Book List</a>
            <ul class="sub-menu" id="book-sub">
                <li><a href="../admin/books.php">All Books</a></li>
                <li><a href="../admin/book_list.php?category=programming">Programming</a></li>
                <li><a href="../admin/book_list.php?category=networking">Networking</a></li>
                <li><a href="../admin/book_list.php?category=database">Database</a></li>
                <li><a href="../admin/book_list.php?category=electronics">Electronics</a></li>
            </ul>
        </li>
        <li class="has-sub">
            <a href="#" onclick="toggleSub('mgmt-sub'); return false;"><i class="far fa-edit"></i> Book Management</a>
            <ul class="sub-menu" id="mgmt-sub">
                <li><a href="../admin/add_book.php">Add New Book</a></li>
                <li><a href="../admin/update_book.php">Update Book</a></li>
                <li><a href="../admin/remove_book.php">Remove Book</a></li>
            </ul>
        </li>
        <li><a href="../admin/shelf_list.php"><i class="fas fa-list-ul"></i> Shelf List</a></li>
        <li class="has-sub">
            <a href="#" onclick="toggleSub('shelf-sub'); return false;"><i class="far fa-edit"></i> Shelf Management</a>
            <ul class="sub-menu" id="shelf-sub">
                <li><a href="../admin/add_shelf.php">Add New Shelf</a></li>
                <li><a href="../admin/update_shelf.php">Update Shelf</a></li>
                <li><a href="../admin/remove_shelf.php">Remove Shelf</a></li>
            </ul>
        </li>
        <li><a href="../admin/book_order.php"><i class="fas fa-book-reader"></i> Book Issue</a></li>
        <li><a href="../admin/book_received.php"><i class="fas fa-arrow-alt-circle-down"></i> Book Received</a></li>
        <li><a href="../admin/student_info.php"><i class="fas fa-user-graduate"></i> Student Info</a></li>
        <li><a href="../admin/student_request.php"><i class="fas fa-comments"></i> Student Request</a></li>
        <li><a href="../admin/remove_student.php"><i class="fas fa-user-slash"></i> Remove Student</a></li>
        <li class="has-sub">
            <a href="#" onclick="toggleSub('settings-sub'); return false;"><i class="fas fa-cog"></i> Settings</a>
            <ul class="sub-menu" id="settings-sub">
                <li><a href="../admin/edit_info.php">Edit Info</a></li>
                <li><a href="../admin/change_password.php">Change Password</a></li>
            </ul>
        </li>
        <li><a href="../admin/logout.php"><i class="fas fa-sign-out-alt"></i> Log out</a></li>
    </ul>
</nav>
<div class="content">
<?php
$notif = getNotification();
if ($notif): ?>
    <div class="alert-<?= $notif['type'] == 'error' ? 'error' : 'success' ?>">
        <?= htmlspecialchars($notif['message']) ?>
    </div>
<?php endif; ?>
