<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Admin') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = trim($_POST['RollNo'] ?? '');
$bookid = (int)($_POST['BookId'] ?? 0);
if (!$rollno || !$bookid) { set_flash('error', 'Invalid request.'); header('Location: renew_requests.php'); exit; }

mysqli_begin_transaction($conn);
try {
    $stmt = mysqli_prepare($conn, "SELECT Title FROM book WHERE BookId=?");
    mysqli_stmt_bind_param($stmt, 'i', $bookid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $title);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $s = mysqli_prepare($conn, "UPDATE record SET Due_Date=DATE_ADD(Due_Date, INTERVAL 30 DAY), Renewals_left=Renewals_left-1 WHERE RollNo=? AND BookId=? AND Date_of_Return IS NULL AND Date_of_Issue IS NOT NULL ORDER BY id DESC LIMIT 1");
    mysqli_stmt_bind_param($s, 'si', $rollno, $bookid);
    mysqli_stmt_execute($s);
    if (mysqli_stmt_affected_rows($s) < 1) { mysqli_stmt_close($s); throw new Exception('Renewal record not found.'); }
    mysqli_stmt_close($s);

    $s = mysqli_prepare($conn, "DELETE FROM renew WHERE RollNo=? AND BookId=?");
    mysqli_stmt_bind_param($s, 'si', $rollno, $bookid);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $msg = "Your renewal of \"{$title}\" has been accepted (+30 days)";
    $s = mysqli_prepare($conn, "INSERT INTO message (RollNo, Msg, Date, Time) VALUES (?, ?, CURDATE(), CURTIME())");
    mysqli_stmt_bind_param($s, 'ss', $rollno, $msg);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    mysqli_commit($conn);
    set_flash('success', "Renewal accepted for {$rollno} — \"{$title}\".");
} catch (Exception $e) {
    mysqli_rollback($conn);
    set_flash('error', $e->getMessage());
}
header('Location: renew_requests.php'); exit;
