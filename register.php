<?php
session_start();
include "config.php";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = rand(100000,999999);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "Email already exists";
    }else{

        mysqli_query($conn,"INSERT INTO users(name,email,password,otp)
        VALUES('$name','$email','$password','$otp')");

        $_SESSION['email'] = $email;

        echo "Your OTP is: $otp <br>";  // For testing
        echo "<a href='verify.php'>Verify Now</a>";
    }
}
?>

<form method="POST">
<input type="text" name="name" placeholder="Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button name="register">Register</button>
</form>