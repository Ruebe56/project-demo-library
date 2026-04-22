<?php
require('dbconn.php');
if (empty($_SESSION['RollNo']) || $_SESSION['Type'] !== 'Student') { header('Location: ../index.php'); exit; }
verify_csrf();

$rollno = $_SESSION['RollNo'];
$bookid = (int)($_POST['BookId'] ?? 0);
if (!$bookid) { set_flash('error', 'Invalid request.'); header('Location: current.php'); exit; }

// Check not already in return queue
$stmt = mysqli_prepare($conn, "SELECT RollNo FROM `return` WHERE RollNo=? AND BookId=?");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt);
mysqli_stmt_close($stmt);

if ($exists) { set_flash('error', 'Return request already submitted.'); header('Location: current.php'); exit; }

$stmt = mysqli_prepare($conn, "INSERT INTO `return` (RollNo, BookId) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, 'si', $rollno, $bookid);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

set_flash('success', 'Return request submitted. Awaiting admin confirmation.');
header('Location: current.php'); exit;
