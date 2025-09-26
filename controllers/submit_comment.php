<?php
session_start();
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['auth'];
    $post_id = $_POST['post_id'];
    $content = $_POST['content'];
    $conn = mysqli_connect("localhost", "root", "", "clean_blog");
    if (!$conn) {
        die("Connection Failed : " . mysqli_connect_error());
    }
    $sql = "INSERT INTO `comments`(`user_id`, `post_id`,`content`) 
    VALUES ('$user_id','$post_id','$content')";
    $result=mysqli_query($conn,$sql);
    
    if ($result) {
        $_SESSION['success'] = "Your Comment has been sent but is being reviewed";
        header("Location: index.php?page=post&id=" . $post_id);
        exit(); 
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}else{
    echo "No";
}