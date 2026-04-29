<?php
session_start();
include('connect.php');
$username =$_POST["username"];
$password = $_POST["pwd"];  
$log=mysqli_query($conn,"SELECT * FROM registration WHERE username='$username'AND passwords ='$password'");
$row=mysqli_fetch_array($log);
$hp=mysqli_num_rows($log); 
 if($hp>0){
   //  echo "user exist";
   
 $_SESSION['access_admin_page'] = true;
    header("Location: weatherapp.php");
    exit; 
 }
 else{ 
          header("Location: login.html");
          exit;
 }