

<?php
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ FIXED SHIPPING & DISCOUNT (ONLY CHECKOUT LEVEL)
$shipping_charge = 16;   // Shipping charge (order level)
$discount_per_item = 200; // Flat discount PER ITEM (quantity ke saath multiply hoga)

// ✅ FETCH CART ITEMS
$stmt = $con->prepare("
    SELECT c.product_id, c.quantity, p.price, p.name 
    FROM carts c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

$total = 0;
$items = [];

while ($row = $res->fetch_assoc()) {
    $items[] = $row;
    $total += $row['price'] * $row['quantity'];
}

// ✅ TOTAL QUANTITY NIKALO
$total_qty = 0;
foreach ($items as $it) {
    $total_qty += $it['quantity'];
}

// ✅ FINAL DISCOUNT = PER ITEM DISCOUNT x TOTAL QTY
$discount_amount = $discount_per_item * $total_qty;

// ✅ FINAL PAYABLE CALCULATION
$final_total = $total - $discount_amount + $shipping_charge;
if ($final_total < 0) {
    $final_total = 0;
}

// If cart empty
if (empty($items)) {
    die("Your cart is empty. <a href='/My_Shop/pages/home.php'>Go Home</a>");
}

// ✅ PLACE ORDER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {

    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];

    // ✅ Safe payment validation
    $allowed_methods = ['COD', 'UPI', 'CARD'];
    if (!in_array($payment_method, $allowed_methods)) {
        $error = "Invalid Payment Method";
    } elseif (empty($address)) {
        $error = "Address is required.";
    } else {

        $status = "pending";

        // ✅ INSERT INTO YOUR EXISTING ORDERS TABLE
        $stmt2 = $con->prepare("INSERT INTO orders (user_id, total, address, payment_method, status) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("idsss", $user_id, $final_total, $address, $payment_method, $status);
        $stmt2->execute();

        $order_id = $stmt2->insert_id;
        $stmt2->close();

        // ✅ INSERT ORDER ITEMS
        $stmt3 = $con->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

        foreach ($items as $it) {
            $stmt3->bind_param("iiid", $order_id, $it['product_id'], $it['quantity'], $it['price']);
            $stmt3->execute();
        }

        $stmt3->close();

        // ✅ CLEAR CART
        $del = $con->prepare("DELETE FROM carts WHERE user_id = ?");
        $del->bind_param("i", $user_id);
        $del->execute();
        $del->close();

        // ✅ REDIRECT
        header("Location: /My_Shop/pages/orders.php?ordered=1");
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
</head>
<body>
<div class="checkout-container">

    <h2>Confirm Your Order</h2>

    <div class="summary-box">
        <div class="cart-title">Order Summary</div>

        <?php foreach ($items as $it): ?>
        <div class="summary-item">
            <span><?php echo $it['name']; ?> (x<?php echo $it['quantity']; ?>)</span>
            <span>₹<?php echo $it['price'] * $it['quantity']; ?></span>
        </div>
        <?php endforeach; ?>

        <!-- ✅ SAME STYLE AS SHIPPING FOR DISCOUNT -->
        <div class="total">Subtotal: ₹<?php echo $total; ?></div>
        <div class="total">Discount: -₹<?php echo $discount_amount; ?></div>
        <div class="total">Shipping Charge: ₹<?php echo $shipping_charge; ?></div>
        <hr>
        <div class="total"><strong>Final Payable: ₹<?php echo $final_total; ?></strong></div>
    </div>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label><strong>Delivery Address:</strong></label>
        <textarea name="address" required placeholder="Enter your complete address..."></textarea>

        <div class="payment-section">
            <label><strong>Select Payment Method:</strong></label>

            <label class="payment-method">
                <input type="radio" name="payment_method" value="COD" required>
                Cash on Delivery (COD)
            </label>

            <label class="payment-method">
                <input type="radio" name="payment_method" value="UPI" required>
                UPI Payment (Google Pay / PhonePe / Paytm)
            </label>

            <label class="payment-method">
                <input type="radio" name="payment_method" value="CARD" required>
                Credit / Debit Card
            </label>
        </div>

        <button type="submit" name="place_order">Place Order</button>
    </form>

</div>
</body>
</html>

<?php include __DIR__ . '/../includes/footer.php'; ?>
