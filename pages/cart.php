<?php
// pages/cart.php
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

$user = $_SESSION['user_id'];
global $con;

// UPDATE or REMOVE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Update quantities
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] as $cart_id => $q) {
            $q = max(1, intval($q));

            $stmt = $con->prepare("UPDATE carts SET quantity=? WHERE id=? AND user_id=?");
            $stmt->bind_param("iii", $q, $cart_id, $user);
            $stmt->execute();
            $stmt->close();
        }
        $msg = "Cart updated.";
    }

    // Remove item
    elseif (isset($_POST['remove'])) {
        $cid = intval($_POST['remove']);

        $stmt = $con->prepare("DELETE FROM carts WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $cid, $user);
        $stmt->execute();
        $stmt->close();

        $msg = "Item removed.";
    }
}

// GET cart items
$res = $con->prepare("
    SELECT c.id AS cart_id, p.*, c.quantity 
    FROM carts c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$res->bind_param("i", $user);
$res->execute();
$result = $res->get_result();

$total = 0;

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
  <?php if (isset($msg)) echo "<p style='color:green'>".esc($msg)."</p>"; ?>
 <h2 style="text-align:center;margin-top:12px;">Your Cart</h2>
<form method="POST">
<table class="table">
 
  <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
      </tr>
  </thead>

  <tbody>
  <?php while ($row = $result->fetch_assoc()): 
      $subtotal = $row['price'] * $row['quantity'];
      $total += $subtotal;
  ?>
    <tr>
      <td><?php echo esc($row['name']); ?></td>
      <td>₹<?php echo $row['price']; ?></td>

      <td>
        <input class="input" type="number" 
               name="qty[<?php echo $row['cart_id']; ?>]" 
               value="<?php echo $row['quantity']; ?>" 
               min="1">
      </td>

      <td>₹<?php echo number_format($subtotal, 2); ?></td>

      <td>
        <button class="btn" 
                name="remove" 
                value="<?php echo $row['cart_id']; ?>" 
                type="submit">
            Remove
        </button>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<div style="margin-top:10px">
  <strong>Total: ₹<?php echo number_format($total, 2); ?></strong>
</div>

<div class = "cart-btn" style="margin-top:10px">
  <button class="btn btn-primary" name="update" type="submit" style = " margin-bottom:20px;">Update Cart</button>
  <a class="btn btn-danger" href="/My_Shop/pages/checkout.php" style = "background:red; margin-bottom:20px;">Proceed to Checkout</a>
</div>
</form>
</body>
</html>



<?php include __DIR__ . '/../includes/footer.php'; ?>