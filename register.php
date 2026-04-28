<?php
$uname =$_GET["username"];
$email = $_GET["email"];
$password = $_GET["pwd"];
// echo "Your username is: ".$uname."<br>";
// echo "Your password is: ".$password."<br>";
// echo "Your email is: ".$email."<br>";
// inserting data into database
// start with db connection
$conn= new mysqli('localhost','root','','student registration');
if($conn){
echo"connect successfully";
}
else{
    echo"failed to connect";
}
$reg=mysqli_query($conn,"INSERT INTO registration(username,email,passwords)VALUES('$uname','$email','$password')");
if($reg){
    echo("<script>alert('user has been registered successfully');window.location='login.html'</script>");

}
else{
    echo("<script>alert('failed to register');window.location='index.html'</script>");

}
 