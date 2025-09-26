<?php 
session_start();
if(isset($_POST['submit'])){
    $name        =    $_POST['name'];
    $email       =    $_POST['email'];
    $phone       =    $_POST['phone'];
    $message     =    $_POST['message'];


    if(empty($name) || empty($email) || empty($phone) || empty($message )){
        $_SESSION['message'] = "All fields are required!";
    } else {
        $conn = mysqli_connect("localhost","root","","vcare");
        if(!$conn){
            die("Connection Failed : " . mysqli_connect_error());
        }
        $sql = "INSERT INTO `messages`(`name`, `phone_number`, `email`, `message`)  
                                VALUES ('$name','$phone','$email','$message')";
        $result = mysqli_query($conn, $sql);
        if($result){
            $_SESSION['message'] = "Message Sent successfully";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

require_once BASE_PATH . "views/contact.php";