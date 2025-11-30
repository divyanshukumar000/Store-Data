<?php
// admin/delete_product.php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {

    // Get product for image deletion
    $p = getProduct($id);

    // Delete product image if exists
    if ($p && !empty($p['image'])) {
        @unlink(__DIR__ . '/../uploads/' . $p['image']);
    }

    // FIXED: correct table name = product
    $stmt = $con->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: /My_Shop/admin/view_products.php");
exit;