<?php
session_start();

// Saare session variable clear
$_SESSION = [];

// Session destroy
session_destroy();

// Admin ya user dono ko login page par redirect kar do
header("Location: /My_Shop/auth/login.php");
exit;
?>