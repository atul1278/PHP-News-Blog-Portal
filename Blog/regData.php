<?php
$conn = mysqli_connect("localhost","root","","blog");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
$last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
$Email      = mysqli_real_escape_string($conn, $_POST['email']);
$Password   = mysqli_real_escape_string($conn, $_POST['password']);
$cPassword  = mysqli_real_escape_string($conn, $_POST['cpassword']);

if ($Password !== $cPassword) {
    echo "<script>alert('Passwords do not match'); window.history.back();</script>";
    exit();
}

// Encrypt password before storing
$hashedPassword = password_hash($Password, PASSWORD_BCRYPT);

$sql = "INSERT INTO register_user(first_name,last_name,email,password) 
        VALUES('$first_name','$last_name','$Email','$hashedPassword')";

if(mysqli_query($conn,$sql)){
    echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Registration Failed'); window.history.back();</script>";
}
?>
