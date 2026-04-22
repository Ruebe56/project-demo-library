<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
verify_csrf();

$record_id = (int)($_POST['RecordId'] ?? 0);
if (!$record_id) { set_flash('error', 'Invalid request.'); header('Location: issue_requests.php'); exit; }

$stmt = mysqli_prepare($conn, "SELECT rec.RollNo, b.Title FROM record rec JOIN book b ON b.BookId=rec.BookId WHERE rec.id=? AND rec.Date_of_Issue IS NULL");
mysqli_stmt_bind_param($stmt, 'i', $record_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $rollno, $title);
if (!mysqli_stmt_fetch($stmt)) { mysqli_stmt_close($stmt); set_flash('error', 'Request not found or already processed.'); header('Location: issue_requests.php'); exit; }
mysqli_stmt_close($stmt);

mysqli_begin_transaction($conn);
try {
    $s = mysqli_prepare($conn, "DELETE FROM record WHERE id=? AND Date_of_Issue IS NULL");
    mysqli_stmt_bind_param($s, 'i', $record_id);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $msg = "Your request for issue of \"{$title}\" has been rejected";
    $s = mysqli_prepare($conn, "INSERT INTO message (RollNo, Msg, Date, Time) VALUES (?, ?, CURDATE(), CURTIME())");
    mysqli_stmt_bind_param($s, 'ss', $rollno, $msg);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    mysqli_commit($conn);
    set_flash('success', "Issue request rejected for {$rollno}.");
} catch (Exception $e) {
    mysqli_rollback($conn);
    set_flash('error', $e->getMessage());
}
header('Location: issue_requests.php'); exit;
