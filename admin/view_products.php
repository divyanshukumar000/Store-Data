<?php
// admin/view_products.php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

include __DIR__ . '/../includes/header.php';

// FIXED table name (product)
$res = $con->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h2>Admin - Products</h2>

<div class="add" style ="text-align: center; margin-bottom:12px;">
  <a class="btn btn-primary" href="/My_Shop/admin/add_product.php" style = "padding:8px;margin:auto;">Add New Product</a>
</div>


<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>

  <?php while($p = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $p['id']; ?></td>

      <td>
        <img src="/My_Shop/uploads/<?php echo esc($p['image']); ?>" width="60" alt="">
      </td>

      <td><?php echo esc($p['name']); ?></td>

      <td>₹<?php echo $p['price']; ?></td>

      <td><?php echo $p['stock']; ?></td>

      <td>
        <a class="btn btn-primary" href="/My_Shop/admin/edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
        <a class="btn btn-danger" href="/My_Shop/admin/delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>

  </tbody>
</table>
</body>
</html>


<?php include __DIR__ . '/../includes/footer.php'; ?>