<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
verify_csrf();

$record_id = (int)($_POST['RecordId'] ?? 0);
if (!$record_id) { set_flash('error', 'Invalid request.'); header('Location: issue_requests.php'); exit; }

// Pre-fetch record info (early exit before opening tx)
$stmt = mysqli_prepare($conn, "SELECT rec.RollNo, rec.BookId, b.Title, b.Availability, u.Category FROM record rec JOIN book b ON b.BookId=rec.BookId JOIN user u ON u.RollNo=rec.RollNo WHERE rec.id=? AND rec.Date_of_Issue IS NULL");
mysqli_stmt_bind_param($stmt, 'i', $record_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $rollno, $bookid, $title, $avail, $category);
if (!mysqli_stmt_fetch($stmt)) { mysqli_stmt_close($stmt); set_flash('error', 'Request not found or already processed.'); header('Location: issue_requests.php'); exit; }
mysqli_stmt_close($stmt);

if ($avail < 1) { set_flash('error', "Book \"{$title}\" is out of stock."); header('Location: issue_requests.php'); exit; }

$days = ($category === 'GEN' || $category === 'OBC') ? 60 : 180;

mysqli_begin_transaction($conn);
try {
    // Lock book row and re-check availability inside tx
    $lock = mysqli_prepare($conn, "SELECT Availability FROM book WHERE BookId=? FOR UPDATE");
    mysqli_stmt_bind_param($lock, 'i', $bookid);
    mysqli_stmt_execute($lock);
    mysqli_stmt_bind_result($lock, $locked_avail);
    mysqli_stmt_fetch($lock);
    mysqli_stmt_close($lock);
    if ($locked_avail < 1) throw new Exception("Book \"{$title}\" is out of stock.");

    $s = mysqli_prepare($conn, "UPDATE record SET Date_of_Issue=CURDATE(), Due_Date=DATE_ADD(CURDATE(), INTERVAL ? DAY), Renewals_left=1 WHERE id=? AND Date_of_Issue IS NULL");
    mysqli_stmt_bind_param($s, 'ii', $days, $record_id);
    mysqli_stmt_execute($s);
    if (mysqli_stmt_affected_rows($s) < 1) { mysqli_stmt_close($s); throw new Exception('Request already processed.'); }
    mysqli_stmt_close($s);

    $s = mysqli_prepare($conn, "UPDATE book SET Availability=Availability-1 WHERE BookId=? AND Availability>0");
    mysqli_stmt_bind_param($s, 'i', $bookid);
    mysqli_stmt_execute($s);
    if (mysqli_stmt_affected_rows($s) < 1) { mysqli_stmt_close($s); throw new Exception("Book \"{$title}\" is out of stock."); }
    mysqli_stmt_close($s);

    $msg = "Your request for issue of \"{$title}\" has been accepted";
    $s = mysqli_prepare($conn, "INSERT INTO message (RollNo, Msg, Date, Time) VALUES (?, ?, CURDATE(), CURTIME())");
    mysqli_stmt_bind_param($s, 'ss', $rollno, $msg);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    mysqli_commit($conn);
    set_flash('success', "Issue approved for {$rollno} — \"{$title}\" ({$days}-day loan).");
} catch (Exception $e) {
    mysqli_rollback($conn);
    set_flash('error', $e->getMessage());
}
header('Location: issue_requests.php'); exit;
