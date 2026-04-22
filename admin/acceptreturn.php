<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = trim($_POST['RollNo'] ?? '');
$bookid = (int)($_POST['BookId'] ?? 0);
if (!$rollno || !$bookid) { set_flash('error', 'Invalid request.'); header('Location: return_requests.php'); exit; }

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT r.id, r.Due_Date, b.Title FROM record r JOIN book b ON b.BookId=r.BookId WHERE r.RollNo=? AND r.BookId=? AND r.Date_of_Return IS NULL AND r.Date_of_Issue IS NOT NULL ORDER BY r.id DESC LIMIT 1 FOR UPDATE");
    mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $record_id, $due_date, $title);
    if (!mysqli_stmt_fetch($stmt)) { mysqli_stmt_close($stmt); throw new Exception('Record not found.'); }
    mysqli_stmt_close($stmt);

    $today   = new DateTime();
    $due     = new DateTime($due_date);
    $overdue = max(0, $today->diff($due)->days * ($today > $due ? 1 : -1));
    $dues    = $overdue > 0 ? $overdue * FINE_PER_DAY : 0;

    $s = mysqli_prepare($conn, "UPDATE record SET Date_of_Return=CURDATE(), Dues=? WHERE id=?");
    mysqli_stmt_bind_param($s, 'di', $dues, $record_id);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $s = mysqli_prepare($conn, "UPDATE book SET Availability=Availability+1 WHERE BookId=?");
    mysqli_stmt_bind_param($s, 'i', $bookid);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $s = mysqli_prepare($conn, "DELETE FROM `return` WHERE RollNo=? AND BookId=?");
    mysqli_stmt_bind_param($s, 'si', $rollno, $bookid);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $fine_note = $dues > 0 ? " Fine: RM " . number_format($dues, 2) : '';
    $msg = "Your return of \"{$title}\" has been accepted.{$fine_note}";
    $s = mysqli_prepare($conn, "INSERT INTO message (RollNo, Msg, Date, Time) VALUES (?, ?, CURDATE(), CURTIME())");
    mysqli_stmt_bind_param($s, 'ss', $rollno, $msg);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    mysqli_commit($conn);
    set_flash('success', "Return accepted for {$rollno}.{$fine_note}");
} catch (Exception $e) {
    mysqli_rollback($conn);
    set_flash('error', $e->getMessage());
}
header('Location: return_requests.php'); exit;
