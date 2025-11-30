<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $price = $_POST['price'];
    $desc  = trim($_POST['description']);
    $stock = intval($_POST['stock']);

    $imgName = null;

    if (!empty($_FILES['image']['name'])) {

        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {

            $tmp = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            $allowed = ['jpg','jpeg','png','gif','webp'];

            if (!in_array($ext, $allowed)) {
                $error = "Invalid image type.";
            } else {
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $imgName = uniqid('p_', true) . '.' . $ext;
                move_uploaded_file($tmp, $uploadDir . $imgName);
            }
        }
    }

    if (!isset($error)) {

        $stmt = $con->prepare("INSERT INTO products (name, price, description, image, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdssi", $name, $price, $desc, $imgName, $stock);

        if ($stmt->execute()) {
            $success = "Product added successfully.";
        } else {
            $error = "Failed to add product.";
        }

        $stmt->close();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/My_Shop/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <h2>Admin - Add Product</h2>
<div class="form 2">

<?php if(isset($error)) echo "<p style='color:red'>".esc($error)."</p>"; ?>
<?php if(isset($success)) echo "<p style='color:green'>".esc($success)."</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <input class="input" type="text" name="name" placeholder="Product name" required>
    <input class="input" type="number" step="0.01" name="price" placeholder="Price" required>
    <textarea class="input" name="description" placeholder="Description"></textarea>
    <input class="input" type="number" name="stock" placeholder="Stock" value="10" required>
    <input class="input" type="file" name="image" accept="image/*">
    <button class="btn" type="submit">Add Product</button>
</form>

</div>
</body>
</html>


<?php include __DIR__ . '/../includes/footer.php'; ?>
