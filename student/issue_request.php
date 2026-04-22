<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = $_SESSION['RollNo'];
$bookid = (int)($_POST['BookId'] ?? 0);
if (!$bookid) { set_flash('error', 'Invalid book.'); header('Location: book.php'); exit; }

// Check book availability
$stmt = mysqli_prepare($conn, "SELECT Title, Availability FROM book WHERE BookId=?");
mysqli_stmt_bind_param($stmt, 'i', $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $title, $avail);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($avail < 1) { set_flash('error', 'Book is not available.'); header('Location: book.php'); exit; }

// Check no existing active or pending request
$stmt = mysqli_prepare($conn, "SELECT id FROM record WHERE RollNo=? AND BookId=? AND Date_of_Return IS NULL");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);

if ($exists) { set_flash('error', 'You already have an active or pending request for this book.'); header('Location: book.php'); exit; }

$stmt = mysqli_prepare($conn, "INSERT INTO record (RollNo, BookId, Time) VALUES (?, ?, CURTIME())");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

set_flash('success', "Borrow request submitted for \"{$title}\". Awaiting admin approval.");
header('Location: book.php'); exit;
