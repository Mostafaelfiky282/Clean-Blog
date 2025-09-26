<?php 
if(isset($_POST['submit'])){
    $name        =    $_POST['name'];
    $email       =    $_POST['email'];
    $phone       =    $_POST['phone'];


    if(empty($name) || empty($email) || empty($phone)){
        $_SESSION['message'] = "All fields are required!";
    } else {
        $conn = mysqli_connect("localhost","root","","vcare");
        if(!$conn){
            die("Connection Failed : " . mysqli_connect_error());
        }
        $sql = "INSERT INTO `books`(`name`, `phone`, `email`)  
                                VALUES ('$name','$phone','$email')";
        $result = mysqli_query($conn, $sql);
        if($result){
            $_SESSION['message'] = "book maked successfully";
            redirect(("index.php?page=doctors"));
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}