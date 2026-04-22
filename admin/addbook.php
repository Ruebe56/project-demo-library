<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title     = trim($_POST['Title'] ?? '');
    $publisher = trim($_POST['Publisher'] ?? '');
    $year      = trim($_POST['Year'] ?? '');
    $qty       = (int)($_POST['Availability'] ?? 0);
    $authors   = array_filter(array_map('trim', explode(',', $_POST['Authors'] ?? '')));

    if ($title && $publisher && $year && $qty > 0 && !empty($authors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO book (Title, Publisher, Year, Availability) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssi', $title, $publisher, $year, $qty);
        mysqli_stmt_execute($stmt);
        $book_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        foreach ($authors as $author) {
            $stmt = mysqli_prepare($conn, "INSERT INTO author (BookId, Author) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'is', $book_id, $author);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
        set_flash('success', "Book \"{$title}\" added (ID #{$book_id}).");
        header('Location: book.php'); exit;
    } else {
        set_flash('error', 'All fields are required and quantity must be at least 1.');
    }
}
$csrf = $_SESSION['csrf_token'];
?>
<?php require('incl/head.php'); ?>
<?php require('incl/navbar.php'); ?>
<?php require('incl/sidebar.php'); ?>

<div class="page-header">
    <h4>Add Book</h4>
    <p>Add a new book to the library collection</p>
</div>

<div class="card" style="max-width:640px">
    <div class="card-header">Book Details</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="Title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Publisher</label>
                <input type="text" name="Publisher" class="form-control" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">Year</label>
                    <input type="text" name="Year" class="form-control" maxlength="4" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="Availability" class="form-control" min="1" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Authors <small class="text-muted fw-400">(comma-separated)</small></label>
                <input type="text" name="Authors" class="form-control" placeholder="e.g. John Doe, Jane Smith" required>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Add Book</button>
                <a href="book.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require('incl/footer.php'); ?>
