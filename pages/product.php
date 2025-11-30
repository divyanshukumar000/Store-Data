<?php
// pages/product.php
require_once __DIR__ . '/../includes/functions.php';

// Product ID fetch
$id = intval($_GET['id'] ?? 0);

// Correct function call from functions.php (which uses $con)
$product = getProduct($id);

// If product not found → redirect
if (!$product) {
    header("Location: /My_Shop/pages/home.php");
    exit;
}

// Add to carts logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    if (!isLoggedIn()) {
        header("Location: /My_Shop/auth/login.php");
        exit;
    }

    global $con;
    $qty = max(1, intval($_POST['qty']));
    $user = $_SESSION['user_id'];

    // Check if product already exists in carts
    $stmt = $con->prepare("SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user, $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Already exists → update qty
        $row = $res->fetch_assoc();
        $new_qty = $row['quantity'] + $qty;

        $stmt2 = $con->prepare("UPDATE carts SET quantity = ? WHERE id = ?");
        $stmt2->bind_param("ii", $new_qty, $row['id']);
        $stmt2->execute();
        $stmt2->close();

    } else {
        // Insert new carts item
        $stmt3 = $con->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt3->bind_param("iii", $user, $id, $qty);
        $stmt3->execute();
        $stmt3->close();
    }

    $stmt->close();
    $success = "Product cart me add ho gaya.";
}

include __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>
<body>
    <div class="view">
<div class="card">
    <img src="/My_Shop/uploads/<?php echo esc($product['image']); ?>" alt="">
    <h2><?php echo esc($product['name']); ?></h2>
    <p><?php echo nl2br(esc($product['description'])); ?></p>
    <p>Price: ₹<?php echo $product['price']; ?></p>
    <p>Stock: <?php echo $product['stock']; ?></p>

    <?php if (isset($success)) echo "<p style='color:green'>".esc($success)."</p>"; ?>

    <form method="POST">
        <input class="input" type="number" name="qty" value="1" min="1" max="<?php echo max(1, $product['stock']); ?>"><br>
        <button class="btn btn-primary" name="add_to_cart">Add to cart</button>
        <a class="btn btn-danger" href="checkout.php">Buy</a>
    </form>
</div>
</div>

</body>
</html>

<?php include __DIR__ . '/../includes/footer.php'; ?>