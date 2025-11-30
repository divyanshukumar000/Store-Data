<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
*{
    margin:0px;
    padding:0px;
    box-sizing: border-box;
}
html, body {
    width: 100%;
    height: 100%;
    overflow-x: hidden;
}
.section-main {
    position: relative;
    padding: 0 !important;
    margin: 0 !important;
    width: 100%;
    height: 100vh;
    overflow: hidden;
}
.section-main video{
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index:1;
}
.section-main::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 2;
}
.navbar {
  display: flex;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 999; 
  padding: 15px ;
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
  align-items: center;
  background-color: #202e3b;
}
.navbar .logo h2{
    color:white;
}
.navbar ul {
    list-style: none;
    display: flex;
    gap: 30px;
    margin: 0;
}
.navbar ul li{
    position: relative;
}
.navbar ul li a{
    text-decoration: none;
    color:gray;
    font-size:18px;
}
.search{
    position: relative;
    width:150px;
}
.search input{
    width:100%;
    height:40px;
    font-size:16px;
    border: 1px solid white;
    color: white !important;
    text-align: center;
    background-color:transparent;
}
.search input:hover,
.search input:focus {
    background-color: white;
    color: #eb8e05 !important; 
    outline: none;
}
.search:hover i {
    color:#eb8e05;
}
.search i{
    position: absolute;
    right: 12px;
    top: 55%; 
    transform: translateY(-50%);
    color:white;
    font-size: 16px;
    cursor: pointer;
}
.menu i{
    color:white ;
    font-size:24px;
}
.navbar ul li ul.dropdown {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 180px;
    z-index: 10;
    background-color:gray; /* dark background */
    padding: 10px 0;
    border-radius: 5px;
}
.navbar ul li:hover ul.dropdown {
    display: block;
}
.dropdown-item {
    display: block;
    padding: 8px 20px;
    color: white;
    text-decoration: none;
    font-size: 16px;
    transition: background 0.3s, color 0.3s;
}

.dropdown-item:hover {
    background-color: #eb8e05; 
    color: white;
}
.section-main .content{
    z-index:3;
    position: relative;
    padding-top:100px;
}
.section-main .content h2, h3{
    color:white;
}
.section-main .content h2{
    font-size:20px;
    font-weight:300px;
}
.section-main .content h3{
    font-size:62px;
}
.content a{
text-decoration: none;
color:white;
}
.content .read{
    width:100%;
    max-width:150px;
    height:40px;
    margin-top:30px;
    border:solid 2px white;
    background-color:transparent;
}
.content .read:hover{
    background-color:#eb8e05;
    transition:1s ease;
}

.content .card{
    padding:20px;
    width:100%;
    max-width:350px;
    height:auto;
    margin: auto;
}
.content .card span{
    font-size:26px;
    color:#202e3b;
}
.content .card p{
margin:20px 0px 8px;
font-size:20px;
color:#5e5e5e;
}
.content .card input{
    padding:12px 16px;
    width:100%;
    margin:14px 0px 0px;
}
.content .card button {
    width: 100% !important;
    display: block !important; 
    background-color: #eb8e05;
    border: none;
    padding: 12px 0;
    margin-top: 14px;
    cursor: pointer;
}

@media (max-width: 991px) {
    .section-main .content h2 {
        font-size: 20px;
        margin-top:30px;
    }
    .section-main .content h3 {
        font-size: 36px;
         margin-top:30px;
    }
    .content .card {
        max-width: 90%;
        margin: 20px auto;
        padding: 15px;
    }
    .content button {
        max-width: 100%;
    }
}

@media (max-width: 576px) {
    .section-main .content{
        padding-top:8px;
    }
    .section-main .content h2 {
        font-size: 18px;
    }
    .section-main .content h3 {
        font-size: 28px;
    }
    .content .card span {
        font-size: 20px;
    }
    .content .card p {
        font-size: 16px;
    }
}
.section-2 {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 20px;
}
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 40px;
}
.box {
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  padding: 40px 25px;
  text-align: center;
  transition: all 0.3s ease;
}
.box:hover {
  transform: translateY(-8px);
  box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
}
.box i {
  font-size: 40px;
  color:#ed1c24;
  margin-bottom: 20px;
}
.box a {
  display: block;
  font-size: 20px;
  font-weight: 600;
  color: #222;
  text-decoration: none;
  margin-bottom: 15px;
  transition: color 0.3s ease;
}
.box a:hover {
  color:#eb8e05;
}
.box p {
  font-size: 15px;
  color: #555;
  line-height: 1.6;
}
@media (max-width: 768px) {
  .section-2 {
    margin: 60px auto;
  }

  .box {
    padding: 30px 20px;
  }

  .box i {
    font-size: 35px;
  }
}
.section-3 {
  max-width: 1200px;
  padding: 0 20px;
}

.about-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 50px;
}

.about-text h2 {
  font-size: 18px;
  color:#ed1c24;
}

.about-text h5 {
  font-size: 38px;
  color:#202e3b;
  margin-bottom: 10px;
}

.about-text h6 {
  font-size: 28px;
  color:#202e3b;
  margin-bottom: 25px;
}

.about-text button {
  background-color: #eb8e05;
  border: none;
  padding: 12px 25px;
  border-radius: 8px;
  transition: 0.3s;
}

.about-text button:hover {
  background-color:#ed1c24;
}

.about-text button a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
}

.about-images .image-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
}

.about-images img {
  width: 100%;
  border-radius: 12px;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.about-images img:hover {
  transform: scale(1.05);
}
@media (max-width: 992px) {
  .about-container {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .about-images {
    order: -1;
  }

  .about-images .image-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .about-text button {
    margin-top: 15px;
  }
}

@media (max-width: 576px) {
  .about-images .image-grid {
    grid-template-columns: 1fr;
  }
}
.section-4{
  padding:20px;
  margin-top:160px;
  background-color:#f7f7f7;
}
.section-4 img{
  width:100%;
  max-width:550px;
}
@media(max-width:992px){
  .section-4 img{
    max-width: 750px;
  }
  .section-4 h4,p{
    text-align: center;
  }
}
.section-4 h4{
  font-size:26px;
  padding-top:50px;
  font-weight:bold;
  margin:20px 0px 0px;
  color:#eb8e05;
}
.section-4 .number{
  padding-top:50px;
}
.section-4 p{
  padding:10px 0px 0px;
}
.section-4 .number h2{
 color:#ed1c24;
 font-size:36px;
}
.section-4, .section-5 {
  padding-top: 80px;
}
.section-5{
  margin-top:150px;
  align-items:center;
}
.section-5 .box{
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.section-5 .grid{
  display:grid;
  grid-template-columns:repeat(4, 1fr);
  gap:10px;
}
@media (max-width: 992px) {
  .section-5 .grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .section-5 h5 {
    font-size: 28px;
  }
}
@media (max-width: 576px) {
  .section-5 .grid {
    grid-template-columns: 1fr;
  }

  .section-5 h2 {
    font-size: 16px;
  }
}
.section-5 .img-box {
  position: relative;
  overflow: hidden;
}
.section-5 .img-box img{
  width: 100% !important;
  /* height: 250px; */
  object-fit: cover;
  transition: transform 0.4s ease;
}
.section-5 h2{
  font-size:18px;
  color:#ed1c24;
  text-align: center;
}
.section-5 h5{
  font-size:38px;
  text-align: center;
}
.content-1 p{
  color: #ff9900;
  font-size:18px;
}
.content-1{
  padding: 15px 20px;
  text-align: left;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.content-1 span i{
  font-size:14px;
}
.content-2 a{
  text-decoration:none;
  color: #202e3b;
  font-size:20px;
  font-weight:bold;
}
.content-2 span i{
  font-size:20px;
}
.btn-wrap{
  text-align: center;
  margin-top: 40px;
  align-items: center;
}
.btn-wrap .view-btn a{
  color:black;
  text-decoration:none;
}
.view-btn{
  background-color: #eb8e05;
  color: #fff;
  border: none;
  padding: 12px 35px;
  border-radius: 8px;
  font-size: 18px;
  font-weight: 500;
  transition: all 0.3s ease;
}
@media (max-width: 576px) {
  .view-btn {
    font-size: 16px;
    padding: 10px 28px;
  }
}
.section-6{
  background-image:url(https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/banner1.jpg);
  background-position:center;
  background-size: cover;
  position:relative;
  padding:50px 20px;
  margin-top:70px;
  height:auto;
}
.section-6::before{
  content: "";
  position:absolute; 
  inset:0;
  z-index:0;
  background: linear-gradient(180deg, rgba(0,0,0,0.45), rgba(0,0,0,0.55));
}
.testimonial{
  text-align: center;
  overflow: hidden;
  position: relative;
  z-index:1;
}
.section-6 .testimonial h3,
.testimonial h5,
.testimonial q,
.testimonial h4,
.testimonial p,
.testimonial i {
  color:#fff;
}
.testimonial i {
  font-size: 30px;
  margin-bottom: 10px;
}
.section-7{
  padding: 80px 50px;
  margin-top: 60px;
  background-color:#f8f9fa;
  height: auto;
}
.section-7 h5{
  font-size:18px;
  color: #ed1c24;
  margin-bottom: 10px;
 
}
.section-7 h3{
  color:#202e3b;
  font-size:38px;
  line-height: 1.3;
  margin-bottom: 20px;
}
.section-7 p{
  color:#5e5e5e;
  font-size:22px;
  margin-bottom: 28px;
  padding-right: 30px;
}
.section-7 input{
  padding:14px 20px;
  width:100%;
  background-color:#fff;
  margin:16px 0px 0px;
  margin-top:26px;
}
.section-7 button{
  padding:14px 28px;
  width:100%;
  background-color: #eb8e05;
  margin-top:26px;
  border:none;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}
.section-7 .image img {
  width: 100%;
  height: auto;
  border-radius: 10px;
}
.section-7 button:hover{
  background-color: #ed1c24;
  transition:1s;
}

@media (max-width: 991px) {
  .section-7 {
    padding: 60px 20px;
  }
  .section-7 .content {
    text-align: center;
  }
  .section-7 form {
    flex-direction: column;
  }
  .section-7 .content p {
    padding-right: 0;
  }
}
.footer {
  margin-top: 50px;
  padding: 60px 20px;
  background-color: #001524;
  color: white;
}

.footer h6 {
  font-size: 22px;
  margin-bottom: 15px;
}

.footer p {
  color: #cecece;
  font-size: 17px;
  line-height: 1.6;
}

.footer ul {
  padding: 0;
  list-style: none;
}

.footer ul li a {
  color: #cecece;
  text-decoration: none;
  font-size: 16px;
  display: inline-block;
  margin: 5px 0;
}

.footer ul li a:hover {
  color: #eb8e05;
  transition: 0.3s ease;
}

.footer ul span a {
  font-size: 18px;
  border-radius: 50%;
  text-decoration: none;
  background-color: #ffffff0f;
  padding: 10px;
  color: #fff;
  margin-right: 6px;
  display: inline-block;
}

.footer ul span a:hover {
  background-color: #eb8e05;
  transition: 0.4s ease;
}

/* 💡 Responsive design for footer */
@media (max-width: 992px) {
  .footer .row {
    padding: 20px 0;
  }
  .footer .col-lg-3 {
    margin-bottom: 30px;
  }
}

@media (max-width: 768px) {
  .footer {
    text-align: center;
    padding: 40px 15px;
  }

  .footer .row {
    flex-direction: column;
    align-items: center;
  }

  .footer .col-lg-3,
  .footer .col-md-3,
  .footer .col-6 {
    width: 100%;
    margin-bottom: 30px;
  }

  .footer h6 {
    font-size: 20px;
  }

  .footer p {
    font-size: 16px;
  }

  .footer ul span a {
    margin: 6px;
  }
}

@media (max-width: 480px) {
  .footer {
    padding: 30px 10px;
  }

  .footer h6 {
    font-size: 18px;
  }

  .footer ul li a {
    font-size: 15px;
  }
}

    </style>
</head>
<body>
    <div class="navbar">
  <div class="logo">
    <h2>Edukator</h2>
  </div>

  <ul class="right d-none d-lg-flex">
    <li><a href="index.php">Home</a></li>
    <li><a href="About.php">About</a></li>
    <li><a href="Courses.php">Courses</a></li>
    <li><a href="#">Pages</a>
      <ul class="dropdown bg-dark p-2 mt-2 rounded">
        <li><a class="dropdown-item text-white" href="Blog.php">Blog Post</a></li>
        <li><a class="dropdown-item text-white" href="Single.php">Blog Single</a></li>
        <li><a class="dropdown-item text-white" href="404error.php">404 Error Page</a></li>
      </ul>
    </li>
    <li><a href="Contact.php">Contact</a></li>

    <div class="search">
      <i class="fa fa-search"></i>
      <input type="text" placeholder="Search">
    </div>
  </ul>

  <div class="menu d-lg-none d-block">
    <i class="fa-solid fa-bars"></i>
  </div>
</div>

<div class="section-main container-fluid">
  <video src="asset/206779_small.mp4" autoplay muted loop playsinline></video>

          <div class="content container mt-5">
            <div class="row">
                <div class="col-lg-7 col-md-12">
                    <h2>Distance education with fun learning</h2>
                    <h3>Discover best classes for the best learning</h3>
                    <button class="read"><a href="About.php">Read More</a></button>
                </div>
                <div class="col-lg-5 col-md-12">
                    <div class="card">
                        <span>Apply For Admission</span>
                        <p>Make it more simple!</p>
                        <input type="text" placeholder="Your Name">
                        <input type="email" placeholder="Your Email">
                        <button>Apply Now</button>
                    </div>
                </div>
            </div>
        </div>
</div>

    

    <div class="section-2 container mt-5">
        <div class="grid">
            <div class="box">
                <i class="fa-solid fa-users"></i>
                <a href="#">The Best and Most Involved Teachers</a>
                <p>Vivamus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet labore et dolore elit.</p>
            </div>
            <div class="box">
                <i class="fa-solid fa-laptop-code"></i>
                <a href="#">The Large selection of courses and Instruction</a>
                <p>Vivamus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet labore et dolore elit.</p>
            </div>
            <div class="box mx-auto">
                <i class="fa-solid fa-book-open"></i>
                <a href="#">High-Quality Classes & Course Categories</a>
                <p>Vivamus a ligula quam tesque et libero ut justo, ultrices in. Ut eu leo non. Duis sed dolor et amet labore et dolore elit.</p>
            </div>
        </div>
    </div>

    <div class="section-3 container">
  <div class="about-container">
    <div class="about-text">
      <h2>About Us</h2>
      <h5><b>Find courses on almost any</b> Topic</h5>
      <h6>Build your library for your career and personal growth</h6>
      <button onclick="window.location.href='About.php'">View Courses</button>
    </div>

    <div class="about-images">
      <div class="image-grid">
        <img
          src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/1.jpg"
          alt="Course Image 1"
        />
        <img
          src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b8.jpg"
          alt="Course Image 2"
        />
        <img
          src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b3.jpg"
          alt="Course Image 3"
        />
        <img
          src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/2.jpg"
          alt="Course Image 4"
        />
      </div>
    </div>
  </div>
  </div>

    <div class="section-4 container-fluid mt-5">
      <div class="row">
        <div class="col-lg-6 col-md-12">
          <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/ab1.jpg" alt="">
        </div>
        <div class="col-lg-6 col-md-12">
          <h4>The Best and Most Involved Teachers</h4>
          <p>Lorem ipsum viverra feugiat. Pellen tesque libero ut justo, ultrices in ligula.</p>
          <h4>The Large selection of courses and Instruction</h4>
          <p>Lorem ipsum viverra feugiat. Pellen tesque libero ut justo, ultrices in ligula.</p>
          <h4>High-Quality Course Categories</h4>
          <p>Lorem ipsum viverra feugiat. Pellen tesque libero ut justo, ultrices in ligula.</p>
          <div class="row number">
            <div class="col-lg-4 col-md-4 col-4">
          <h2 id="num1" class="number">0</h2>
          <p>Students</p>
        </div>
        <div class="col-lg-4 col-md-4 col-4">
          <h2 id="num2" class="number">0</h2>
          <p>Courses</p>
        </div>
        <div class="col-lg-4 col-md-4 col-4">
          <h2 id="num3" class="number">0</h2>
          <p>Graduates</p>
        </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section-5 container">
      <h2>Featured Courses</h2>
      <h5><b>Popular</b> Courses</h5>
      <div class="grid">
      <div class="box">
        <div class="img-box">
        <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b1.jpg" alt="">
        </div>
        <div class="content-1">
          <p>$53.00</p>
          <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
        </div>
        <div class="content-2">
          <a href="">The Essential Guide to Entrepreneurship</a>
           <span><i class="fa-solid fa-users"></i></span>
          <span> 68 Students enrolled</span>
        </div>
      </div>
      <div class="box">
        <div class="img-box">
          <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b2.jpg" alt="">
        </div>
        <div class="content-1">
          <p>$70.00</p>
          <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
        </div>
        <div class="content-2">
          <a href="">Sounds True’s Freedom to Choose Different</a>
          <span><i class="fa-solid fa-users"></i></span>
          <span> 44 Students enrolled</span>
        </div>
      </div>
      <div class="box">
        <div class="img-box">
        <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b3.jpg" alt="">
        </div>
        <div class="content-1">
          <p>$69.00</p>
          <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
        </div>
        <div class="content-2">
          <a href="">Learn Master JQuery in a Short Period of Time</a>
           <span><i class="fa-solid fa-users"></i></span>
          <span> 74 Students enrolled</span>
        </div>
      </div>
      <div class="box">
        <div class="img-box">
          <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/b4.jpg" alt="">
        </div>
        <div class="content-1">
          <p>$90.00</p>
          <span><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
        </div>
        <div class="content-2">
          <a href="">Business Analysis: Working with Use Cases</a>
           <span><i class="fa-solid fa-users"></i></span>
          <span> 64 Students enrolled</span>
        </div>
        </div>
      </div>
      <div class="btn-wrap">
      <button class="view-btn"  onclick="window.location.href='Courses.php'"> View all courses 
      </button>
      </div>
    </div>

      <div class="section-6 container-fluid">
        <div class="testimonial container">
          <h5>Review</h5>
          <h3>Happy Clients & Feedbacks</h3>
          <div class="row">
            <div class="col-lg-4 col-md-6 col-12">
              <i class="fa-solid fa-quote-left"></i><br>
              <q>Lorem ipsum dolor sit amet elit. Velit beatae laudantium voluptate rem ullam dolore quasi,doloribus tempora.</q>
              <h4>John wilson</h4>
              <p>Example City</p>
            </div>
             <div class="col-lg-4 col-md-6 col-12">
              <i class="fa-solid fa-quote-left"></i><br>
              <q>Lorem ipsum dolor sit amet elit. Velit beatae laudantium voluptate rem ullam dolore quasi,doloribus tempora.</q>
              <h4>John wilson</h4>
              <p>Example City</p>
            </div>
             <div class="col-lg-4 col-md-6 col-12 mx-auto">
              <i class="fa-solid fa-quote-left"></i><br>
              <q>Lorem ipsum dolor sit amet elit. Velit beatae laudantium voluptate rem ullam dolore quasi,doloribus tempora.</q>
              <h4>John wilson</h4>
              <p>Example City</p>
            </div>
          </div>
        </div>
      </div>

      <div class="section-7">
        <div class="row">
          <div class="col-lg-6 col-md-12 content">
            <h5>Join With Us</h5>
            <h3><b>Join us for Free to get instant email</b> updates!</h3>
            <p>Subscribe and get notified at first on the latest update and offers!</p>
            <form action="">
            <input type="text" placeholder="Your Email Address" required><br>
            <button>Subscribe</button>
            </form>
          </div>
          <div class="col-lg-6 col-md-12 image" >
            <img src="https://p.w3layouts.com/demos_new/template_demo/13-07-2021/edukator-liberty-demo_Free/199581931/web/assets/images/ab2.jpg" alt="">
          </div>
        </div>
      </div>

      <div class="footer container-fluid">
        <div class="row container">
          <div class="col-lg-3 col-md-3 col-6">
            <h6>About</h6>
            <p>Lorem ipsum dolor sit amet elit. Velit beatae rem ullam dolore nisi esse quasi, sit amet. Lorem ipsum dolor sit amet elit.voluptatem accusantium doloremque.</p>
            <ul>
              <span>
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
              </span>
            </ul>
          </div>

          
          <div class="col-lg-3 col-md-3 col-6">
            <h6>Useful Links</h6>
            <ul class="link">
              <li><a href="index.php"><i class="fa-solid fa-arrow-right"></i> Home</a></li>
              <li><a href="About.php"><i class="fa-solid fa-arrow-right"></i> About</a></li>
              <li><a href="Courses.php"><i class="fa-solid fa-arrow-right"></i> Courses</a></li>
              <li><a href="Contact.php"><i class="fa-solid fa-arrow-right"></i> Contact</a></li>
            </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-6">
              <h6>Help & Support</h6>
              <ul class="link">
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Live Chart</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Faq</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Support</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Terms of Services</a></li>
              </ul>
            </div>
            <div class="col-lg-3 col-md-3 col-6">
              <h6>Research</h6>
              <ul class="link">
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i>  Academic Divisions</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i>  Student Research</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i>  Centers & Institutes</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i>  Research Facilities</a></li>
              </ul>
            </div>
          
        </div>
      </div>

<script>

 window.addEventListener("scroll", function() {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});


  window.addEventListener("DOMContentLoaded", function() {
  const counters = [
    { id: "num1", target: 5233 },
    { id: "num2", target: 1233 },
    { id: "num3", target: 3000 }
  ];

  counters.forEach(({ id, target }) => {
    const element = document.getElementById(id);
    let count = 0;
    const increment = Math.ceil(target / 200); // smoother animation
    const interval = setInterval(() => {
      count += increment;
      if (count >= target) {
        count = target;
        clearInterval(interval);
      }
      element.textContent = count.toLocaleString();
    }, 30);
  });
});
</script>

</body>


</html>