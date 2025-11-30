<?php
$Host = "localhost";
$User = "root";
$Password = "";
$Database = "gym_item";
$con = mysqli_connect($Host,$User,$Password,$Database);
if (!$con){
   die("Connection error" . mysqli_connect_error());
}
?>