<?php
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Gym Supplements Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/My_Shop/style.css">
</head>
<body>
  
<header class="site-header">
  <div class="navbar">
    <h1><a href="/My_Shop/pages/home.php"><i class="fa-solid fa-dumbbell"></i> Fitness Bajar</a></h1>

    <nav>
      <a href="/My_Shop/pages/home.php"><i class="fa-solid fa-house"></i> Home</a>

      <?php if(isLoggedIn()): ?>
        <a href="/My_Shop/pages/cart.php"><i class="fa-solid fa-cart-shopping"></i> Cart</a>

        <a href="/My_Shop/pages/orders.php"><i class="fa-solid fa-box"></i> My Orders</a>

        <?php if(isAdmin()): ?>
          <a href="/My_Shop/admin/view_products.php"><i class="fa-solid fa-user-shield"></i> Admin</a>
        <?php endif; ?>

        <a href="/My_Shop/auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>

      <?php else: ?>
        <a href="/My_Shop/auth/register.php"><i class="fa-solid fa-user-plus"></i> Register</a>

        <a href="/My_Shop/auth/login.php"><i class="fa-solid fa-user"></i> Login</a>
      <?php endif; ?>

    <input type="text" class="search-input" placeholder="Search products...">
  <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>

   
    
    </nav>
  </div>
</header>
