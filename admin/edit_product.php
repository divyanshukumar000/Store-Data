<?php
// admin/edit_product.php
require_once __DIR__ . '/../includes/functions.php';

if (!isAdmin()) {
    header("Location: /My_Shop/auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$product = getProduct($id);

if (!$product) {
    header("Location: /My_Shop/admin/view_products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $price = $_POST['price'];
    $desc  = trim($_POST['description']);
    $stock = intval($_POST['stock']);
    $imgName = $product['image'];

    // IMAGE UPDATE
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        // delete old image
        if ($imgName) {
            @unlink(__DIR__ . '/../uploads/' . $imgName);
        }

        $tmp = $_FILES['image']['tmp_name'];
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imgName = uniqid('p_') . '.' . $ext;

        move_uploaded_file($tmp, __DIR__ . '/../uploads/' . $imgName);
    }

    // FIXED TABLE NAME + $con
    $stmt = $con->prepare("UPDATE products SET name=?, price=?, description=?, image=?, stock=? WHERE id=?");
    $stmt->bind_param("sdssii", $name, $price, $desc, $imgName, $stock, $id);

    if ($stmt->execute()) {
        $success = "Updated successfully.";
        $product = getProduct($id); // reload updated data
    } else {
        $error = "Update failed.";
    }

    $stmt->close();
}

include __DIR__ . '/../includes/header.php';
?>
<h2>Edit Product</h2>

<div class="form">
  <?php if(isset($error)) echo "<p style='color:red'>".esc($error)."</p>"; ?>
  <?php if(isset($success)) echo "<p style='color:green'>".esc($success)."</p>"; ?>

  <form method="POST" enctype="multipart/form-data">

    <input class="input" type="text" name="name" value="<?php echo esc($product['name']) ?>" required>

    <input class="input" type="number" step="0.01" name="price" 
           value="<?php echo esc($product['price']) ?>" required>

    <textarea class="input" name="description"><?php echo esc($product['description']) ?></textarea>

    <input class="input" type="number" name="stock" value="<?php echo esc($product['stock']) ?>" required>

    <p>Current Image:</p>

    <?php if($product['image']): ?>
      <img src="/My_Shop/uploads/<?php echo esc($product['image']) ?>" width="150">
    <?php endif; ?>

    <input class="input" type="file" name="image" accept="image/*">

    <button class="btn" type="submit">Update Product</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>