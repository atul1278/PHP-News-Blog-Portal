<?php
$conn = mysqli_connect("localhost","root","","blog");

$Password=$_POST['password'];
$Email=$_POST['email'];
$sql="INSERT INTO users (email,password) values('$Email','$Password')";
$check=mysqli_query($conn,$sql);
if($check){
    echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Registration Failed'); window.history.back();</script>";
}

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>
