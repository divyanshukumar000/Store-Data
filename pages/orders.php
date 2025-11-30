<?php
// pages/orders.php
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

$user = $_SESSION['user_id'];
if (isset($_GET['ordered'])) $msg = "Order placed successfully.";

// FIX: use `orders` (NOT order)
$stmt = $con->prepare("SELECT * FROM `orders` WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user);
$stmt->execute();
$orders = $stmt->get_result();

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
  <div class="container mt-4">

  <h2 class="text-center mb-4">
      <i class="fa fa-box"></i> My Orders
  </h2>

  <?php if (isset($msg)): ?>
      <div class="alert alert-success text-center">
          <?php echo esc($msg); ?>
      </div>
  <?php endif; ?>

  <?php while ($o = $orders->fetch_assoc()): ?>

    <div class="card shadow-sm mb-4 border-0" style="border-radius:15px;">
        <div class="card-body">

            <div class="d-flex justify-content-between">
                <h4 class="mb-1">Order #<?php echo $o['id']; ?></h4>

                <!-- Status Badge -->
                <span class="badge 
                    <?php echo ($o['status']=='Pending'?'bg-warning':
                                ($o['status']=='Shipped'?'bg-info':
                                ($o['status']=='Delivered'?'bg-success':'bg-secondary'))); ?>
                    p-2">
                    <?php echo esc($o['status']); ?>
                </span>
            </div>

            <p class="text-muted mb-1">
                <i class="fa fa-calendar"></i> 
                <?php echo $o['created_at']; ?>
            </p>

            <p class="fw-bold">
                Total: ₹<?php echo number_format($o['total'],2); ?>
            </p>

            <p class="text-muted">
                <i class="fa fa-location-dot"></i>
                <?php echo esc($o['address']); ?>
            </p>

            <hr>

            <h5 class="mb-3"><i class="fa fa-cart-shopping"></i> Order Items</h5>

            <div class="table-responsive">
              <table class="table table-striped">
                  <thead>
                      <tr>
                          <th>Product</th>
                          <th>Qty</th>
                          <th>Price</th>
                          <th>Total</th>
                      </tr>
                  </thead>
                  <tbody>

                    <?php
                      $stmt2 = $con->prepare("
                        SELECT oi.quantity, oi.price, p.name 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?
                      ");
                      $stmt2->bind_param("i", $o['id']);
                      $stmt2->execute();
                      $it = $stmt2->get_result();
                      
                      while ($itc = $it->fetch_assoc()):
                    ?>
                      <tr>
                          <td><?php echo esc($itc['name']); ?></td>
                          <td><?php echo $itc['quantity']; ?></td>
                          <td>₹<?php echo number_format($itc['price'],2); ?></td>
                          <td>₹<?php echo number_format($itc['price'] * $itc['quantity'], 2); ?></td>
                      </tr>
                    <?php endwhile; ?>

                  </tbody>
              </table>
            </div>

        </div>
    </div>

  <?php endwhile; ?>

</div>
</body>
</html>


<?php include __DIR__ . '/../includes/footer.php'; ?>
