<?php
require_once '../includes/db.php';
$page_title = 'Add Book';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id     = sanitize($_POST['book_id']);
    $book_name   = sanitize($_POST['book_name']);
    $writer_name = sanitize($_POST['writer_name']);
    $catagory    = sanitize($_POST['catagory']);
    $shelf_id    = sanitize($_POST['shelf_id']);
    $amounts     = (int)$_POST['amounts'];

    if ($amounts <= 0) {
        setNotification('Amount must be greater than 0!', 'error');
    } else {
        $check = $conn->query("SELECT id FROM books WHERE Book_ID='$book_id'")->num_rows;
        if ($check > 0) {
            setNotification('Book ID already exists!', 'error');
        } else {
            $conn->query("INSERT INTO books (Book_ID, Book_Name, Writer_Name, Catagory, Shelf_ID, Amounts)
                VALUES ('$book_id','$book_name','$writer_name','$catagory','$shelf_id',$amounts)");
            setNotification('Book added successfully!', 'success');
        }
    }
    redirect('add_book.php');
}

require_once '../includes/admin_header.php';
$shelves = $conn->query("SELECT * FROM shelfs ORDER BY Shelf_ID");
?>

<h1 class="page-title">Add New Book</h1>

<div class="glass-panel" style="max-width:600px">
    <form method="POST">
        <div class="form-group">
            <label>Book ID</label>
            <input type="text" name="book_id" required placeholder="e.g. BK001">
        </div>
        <div class="form-group">
            <label>Book Name</label>
            <input type="text" name="book_name" required placeholder="Enter book name">
        </div>
        <div class="form-group">
            <label>Writer Name</label>
            <input type="text" name="writer_name" required placeholder="Enter author name">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="catagory" required>
                <option value="">-- Select Category --</option>
                <option>Programming</option>
                <option>Networking</option>
                <option>Database</option>
                <option>Electronics</option>
                <option>Software Development</option>
                <option>Mathematics</option>
                <option>Physics</option>
                <option>Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Shelf</label>
            <select name="shelf_id" required>
                <option value="">-- Select Shelf --</option>
                <?php while ($s = $shelves->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($s['Shelf_ID']) ?>">
                        <?= htmlspecialchars($s['Shelf_ID']) ?> - <?= htmlspecialchars($s['Shelf_Location']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Amount (copies)</label>
            <input type="number" name="amounts" required min="1" placeholder="Number of copies">
        </div>
        <button type="submit" class="btn-primary">Add Book</button>
    </form>
</div>

<?php require_once '../includes/admin_footer.php'; ?>
