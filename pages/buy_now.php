<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

global $con;

$user_id = $_SESSION['user_id'];
$product_id = intval($_GET['id'] ?? 0);

// Clear previous cart (Buy Now mode)
$stmt = $con->prepare("DELETE FROM carts WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

// Add new product in cart with quantity = 1
$stmt = $con->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, 1)");
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();

// Redirect to checkout
header("Location: /My_Shop/pages/checkout.php");
exit;
?>
