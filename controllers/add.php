<?php 
session_start();
if(isset($_POST['send'])){
    $title   =    $_POST['title'];
    $content =    $_POST['content'];
    $desc    =    $_POST['desc'];
    $cat     =    $_POST['cat'];
    $user_id = $_SESSION['auth'];
    if(empty($title) || empty($content) || empty($desc)){
        echo "All fields are required!";
    } else {
        $conn = mysqli_connect("localhost","root","","clean_blog");
        if(!$conn){
            die("Connection Failed : " . mysqli_connect_error());
        }
        
        $sql = "INSERT INTO `posts`(`title`, `content`, `small_desc`,`user_id`, `category_id`)
                VALUES('$title','$content','$desc','$user_id',$cat)";
        $result = mysqli_query($conn, $sql);
        if($result){
            $_SESSION['success'] = "post Created successfully";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

require_once BASE_PATH . "views/add.php";
