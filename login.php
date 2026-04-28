<?php
include('connect.php');
$username =$_GET['username'];
$password = $_GET['pwd'];  
$log=mysqli_query($conn,"SELECT * FROM registration WHERE username='$username'AND passwords ='$password'");
$row=mysqli_fetch_array($log);
$hp=mysqli_num_rows($log);
 
 if($hp>0){
    // echo "user exist";
    header("Location: weatherapp.php");
    exit;

 }
 else{
      echo "user not exist";
 }