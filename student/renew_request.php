<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = $_SESSION['RollNo'];
$bookid = (int)($_POST['BookId'] ?? 0);
if (!$bookid) { set_flash('error', 'Invalid request.'); header('Location: current.php'); exit; }

// Check renewals remaining
$stmt = mysqli_prepare($conn, "SELECT Renewals_left FROM record WHERE RollNo=? AND BookId=? AND Date_of_Return IS NULL AND Date_of_Issue IS NOT NULL ORDER BY id DESC LIMIT 1");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $renewals_left);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($renewals_left < 1) { set_flash('error', 'No renewals remaining for this book.'); header('Location: current.php'); exit; }

// Check not already in renew queue
$stmt = mysqli_prepare($conn, "SELECT RollNo FROM renew WHERE RollNo=? AND BookId=?");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);

if ($exists) { set_flash('error', 'Renewal request already submitted.'); header('Location: current.php'); exit; }

$stmt = mysqli_prepare($conn, "INSERT INTO renew (RollNo, BookId) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

set_flash('success', 'Renewal request submitted. Awaiting admin approval.');
header('Location: current.php'); exit;
