<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/My_Shop/style.css?v=<?php echo time(); ?>">
</head>
<body>
   <footer class="main-footer">
    <div class="footer-container">

        <div class="footer-section">
            <h3><i class="fa-solid fa-dumbbell"></i> FitnessBajar</h3>
            <p>Your trusted fitness & supplements partner.</p>
        </div>

        <div class="footer-section">
            <h4>Quick Links</h4>
            <a href="/My_Shop/pages/home.php">Home</a>
            <a href="/My_Shop/pages/cart.php">Cart</a>
            <a href="/My_Shop/pages/orders.php">Orders</a>
            <a href="/My_Shop/auth/login.php">Login</a>
        </div>

        <div class="footer-section">
            <h4>Contact Us</h4>
            <p><i class="fa-solid fa-phone"></i> +91 6207742806</p>
            <p><i class="fa-solid fa-envelope"></i> support@fitnessbajar.com</p>
            <p><i class="fa-solid fa-location-dot"></i> India</p>
        </div>

        <div class="footer-section">
            <h4>Follow Us</h4>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> FitnessBajar — All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>