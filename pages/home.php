<?php
// pages/home.php
include('../config/db.php');
include('../includes/functions.php');


// require_once __DIR__ . '/../config/db.php';   // ← MOST IMPORTANT
// require_once __DIR__ . '/../includes/functions.php';
include __DIR__ . '/../includes/header.php';

// If your table does not have created_at → use ORDER BY id DESC
$res = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 4");

// Change PDO to Mysqli
$select_product="SELECT * FROM products ORDER BY id ASC LIMIT 4";
$run_product=mysqli_query($con, $select_product);
// $row_product=mysqli_fetch_assoc($run_product);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/My_Shop/home.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="slider">

  <h2>Welcome to Fitness Bajar</h2>
  
  <div class="slide-img">
    <img src="https://plusfitness-production.s3.amazonaws.com/media/images/Blog__Media_poSxAvx.width-1200.png" alt="">
  </div>

  <div class="slide-img">
    <img src="https://t3.ftcdn.net/jpg/14/38/98/68/360_F_1438986864_q2BfKmyIBtz2sjk6efJUtK4QYoozGOHX.jpg" alt="">
  </div>

  <div class="slide-img">
    <img src="https://static.vecteezy.com/system/resources/thumbnails/037/228/850/small/ai-generated-exercise-machines-in-a-gym-free-photo.jpg" alt="">
  </div>

  <div class="slide-img">
      <img src="https://t3.ftcdn.net/jpg/04/29/35/62/360_F_429356296_CVQ5LkC6Pl55kUNLqLisVKgTw9vjyif1.jpg" alt="">
  </div>

</div>
<div class="intro">
  <div class="container">
    <h2>About Fitness Bajar</h2>
    <p>
      Fitness Bajar aapka trusted online store hai jahan aapko 100% genuine 
      nutrition supplement, gym essentials aur fitness products milte hain.  
      Hum best quality, verified brands aur authentic products deliver karne 
      par focus karte hain taaki aap apne fitness goals ko easily achieve kar saken.
    </p>
  </div>
</div>

<div class="section-main">
  <h2>All brands available.....</h2>
</div>
<div class="product-grid container">
  <?php while($p = mysqli_fetch_assoc($run_product)): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>
    </div>
  <?php endwhile; ?>
</div>

<div class="brands">
  <h2>Our Top Brands</h2>
  <div class="brand-slider">
    <div class="brand-track">
      <img src="https://i0.wp.com/iklstore.com/wp-content/uploads/2022/08/gxnlogo.png?fit=400%2C120&ssl=1" alt="">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d8/GNC-Logo.png/1280px-GNC-Logo.png" alt="">
      
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTaxcGi4HWQgQ2sBhEGNXqjSfoppVul6D4ocA&s" alt="">
      <img src="https://dms.mydukaan.io/original/jpeg/media/33535e0f-27c3-422a-a432-95cefd8f7e7c.png" alt="">
      <img src="https://c.buyceps.com/media/brand-logos/Divine_Nutrition_Logo.jpg" alt="">
      <img src="https://www.visa.com/images/merchantoffers/2021-09/1632294759697.Kapiva.png" alt="">


      <img src="https://i0.wp.com/iklstore.com/wp-content/uploads/2022/08/gxnlogo.png?fit=400%2C120&ssl=1" alt="">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d8/GNC-Logo.png/1280px-GNC-Logo.png" alt="">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTaxcGi4HWQgQ2sBhEGNXqjSfoppVul6D4ocA&s" alt="">
      <img src="https://dms.mydukaan.io/original/jpeg/media/33535e0f-27c3-422a-a432-95cefd8f7e7c.png" alt="">
      <img src="https://c.buyceps.com/media/brand-logos/Divine_Nutrition_Logo.jpg" alt="">
      <img src="https://www.visa.com/images/merchantoffers/2021-09/1632294759697.Kapiva.png" alt="">
    </div>
  </div>
</div>

<div class="b-name">
  <h2>Muscle Core(MC) Mart</h2>
</div>
<?php
$res2 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 4");
?>
<div class="product-grid container">
  <?php while($p = $res2->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>
    </div>
  <?php endwhile; ?>
</div>

<div class="b-name">
  <h2>Gxn Mart</h2>
</div>
<?php
$res3 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 14");
?>
<div class="product-grid container">
  <?php while($p = $res3->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>




    </div>
  <?php endwhile; ?>
</div>

<div class="b-name">
  <h2>Gnc Mart</h2>
</div>
<?php
$res4 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 24");
?>
<div class="product-grid container">
  <?php while($p = $res4->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>




    </div>
  <?php endwhile; ?>
</div>

<div class="b-name">
  <h2>MB Mart</h2>
</div>
<?php
$res5 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 34");
?>
<div class="product-grid container">
  <?php while($p = $res5->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>




    </div>
  <?php endwhile; ?>
</div>

<div class="b-name">
  <h2>MT Mart</h2>
</div>
<?php
$res6 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 44");
?>
<div class="product-grid container">
  <?php while($p = $res6->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>




    </div>
  <?php endwhile; ?>
</div>

<div class="combo-section">
  <h2>Combo Pack</h2>
      <div class="combo-slider">
        <div class="combo-slide">
            <img src="https://proteingodam.com/wp-content/uploads/2024/12/PG-Banner-3-1-2048x640-1-1.webp" alt="">
        </div>

        <div class="combo-slide">
            <img src="https://mir-s3-cdn-cf.behance.net/project_modules/1400_webp/ac7496150415553.62fa23d887695.jpg" alt="">
        </div>

        <div class="combo-slide">
            <img src="https://www.shutterstock.com/image-vector/whey-protein-advertising-banner-template-260nw-1634198650.jpg" alt="">
        </div>
    </div>
</div>
<?php
$res7 = $con->query("SELECT * FROM products ORDER BY id ASC LIMIT 10 OFFSET 54");
?>
<div class="product-grid container">
  <?php while($p = $res7->fetch_assoc()): ?>
    <div class="card product">
      <img src="../uploads/<?php echo esc($p['image']) ?>" alt="">
      <h3><?php echo esc($p['name']) ?></h3>
      <p>₹<?php echo $p['price'] ?></p>
      <a class="btn btn-primary" href="product.php?id=<?php echo $p['id'] ?>">View</a>
 <a class="btn btn-danger" href="/My_Shop/pages/buy_now.php?id=<?php echo $p['id']; ?>">Buy Now</a>




    </div>
  <?php endwhile; ?>
</div>

<section class="why-us">
    <h2>Why Choose Us?</h2>

    <div class="why-box">

        <div class="why-item">
            <i class="fa-solid fa-certificate"></i>
            <h4>100% Authentic Products</h4>
        </div>

        <div class="why-item">
            <i class="fa-solid fa-truck-fast"></i>
            <h4>Fast Delivery</h4>
        </div>

        <div class="why-item">
            <i class="fa-solid fa-shield-halved"></i>
            <h4>Secure Payments</h4>
        </div>

        <div class="why-item">
            <i class="fa-solid fa-headset"></i>
            <h4>24/7 Customer Support</h4>
        </div>

    </div>
</section>

<section class="subscribe-section">
    <h2>Get offers & updates</h2>
    <p>Subscribe to receive the latest discounts and product news</p>

    <div class="subscribe-box">
        <input type="email" placeholder="Enter your email">
        <button><i class="fa-solid fa-paper-plane"></i> Subscribe</button>
    </div>
</section>


</body>
</html>


<?php include __DIR__ . '/../includes/footer.php'; ?>