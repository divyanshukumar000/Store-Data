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

</body>
</html>