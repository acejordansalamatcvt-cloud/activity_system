<?php
session_start();
include "config.php";

if(isset($_POST['register'])){
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(username,password)
    VALUES('$username','$password')");
    
    echo "Registration successful!";
}
?>

<h2>User Registration</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="register">Register</button>
</form>