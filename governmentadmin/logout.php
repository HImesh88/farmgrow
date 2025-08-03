<?php
session_start();
unset($_SESSION['admin_username']);  // ✅ Only remove admin session

header("Location: governmentlogin.php");
exit();
