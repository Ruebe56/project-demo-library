<?php
require('dbconn.php');
session_destroy();
header('Location: ../index.php'); exit;
