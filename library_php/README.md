# Library Management System - Pure PHP

Laravel se Pure PHP mein convert kiya gaya project.

## Requirements
- PHP 7.4 ya upar
- MySQL / MariaDB
- XAMPP / WAMP / LAMP

## Setup Steps

### Step 1 — Database banao
1. XAMPP start karo (Apache + MySQL)
2. phpMyAdmin kholao: http://localhost/phpmyadmin
3. `database.sql` file import karo
   - "Import" tab click karo
   - `database.sql` file select karo
   - "Go" dabao

### Step 2 — Project folder mein rakho
```
C:/xampp/htdocs/library/    ← yahan paste karo
```

### Step 3 — DB config check karo
`includes/db.php` file kholao aur check karo:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // apna MySQL username
define('DB_PASS', '');        // apna MySQL password (XAMPP mein usually blank hota hai)
define('DB_NAME', 'library_db');
```

### Step 4 — Browser mein kholao
```
http://localhost/library/
```

## Default Admin Login
- **Email:** admin@library.com
- **Password:** password

## File Structure
```
library/
├── index.php               ← Main entry (student login pe redirect karta hai)
├── database.sql            ← Database setup
├── includes/
│   ├── db.php              ← DB connection + helper functions
│   ├── admin_header.php    ← Admin sidebar/navbar
│   └── admin_footer.php    ← Admin JS/closing tags
├── admin/
│   ├── login.php           ← Admin login
│   ├── signup.php          ← Admin account banao
│   ├── dashboard.php       ← Admin dashboard (stats + recent issues)
│   ├── student_request.php ← Approve/reject students
│   ├── add_book.php        ← New book add karo
│   ├── book_received.php   ← Return confirm karo
│   ├── notify_count.php    ← AJAX notification count
│   └── logout.php
└── student/
    ├── login.php           ← Student login
    ├── signup.php          ← Student registration
    ├── verify_email.php    ← Email verification
    ├── dashboard.php       ← Student dashboard + borrowed books
    ├── shelf_list.php      ← All shelves
    ├── shelf_details.php   ← Shelf books + borrow
    ├── submit_book.php     ← Return request
    ├── notify_count.php    ← AJAX notification count
    └── logout.php
```

## Features
- ✅ Admin: Login/Signup/Password reset
- ✅ Admin: Dashboard with stats
- ✅ Admin: Student approve/reject
- ✅ Admin: Book add/management
- ✅ Admin: Book return confirmation
- ✅ Admin: Fine calculation (Rs.10/day after expiry)
- ✅ Student: Registration + email verification (demo mode)
- ✅ Student: Login with session
- ✅ Student: Browse shelves & books
- ✅ Student: Borrow books (15 day expiry)
- ✅ Student: Return request
- ✅ Real-time notification count (AJAX polling)

## Laravel vs PHP Comparison
| Laravel Feature | Pure PHP Equivalent |
|---|---|
| `Session::get/put` | `$_SESSION[]` |
| `DB::table()->get()` | `mysqli_query()` |
| `Redirect::to()` | `header('Location:')` |
| `Hash::make()` | `password_hash()` |
| `@extends / @yield` | `include 'header.php'` |
| `{{ $var }}` | `<?= htmlspecialchars($var) ?>` |
| `@foreach` | `while ($row = fetch_assoc())` |
| `Request $req` | `$_POST / $_GET` |
