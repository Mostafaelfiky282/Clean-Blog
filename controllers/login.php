<?php
session_start();
if(isset($_POST['send'])){
    $email   =    $_POST['username'];
    $password   =    $_POST['password'];
    $conn = mysqli_connect("localhost","root","","vcare");

    if(!$conn){
        die("Connection Failed : " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM `users` WHERE `email` = '$email'";

    $result = mysqli_query($conn, $sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    
        if (($password == $user['password'])) {
            $_SESSION['auth'] = $user['id'];
            header("location:index.php?page=home"); 
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that email.";
    }
}
require_once BASE_PATH . "views/login.php";