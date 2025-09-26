<?php 
session_start();
$id = $_GET['id'];
if(isset($_POST['send'])){
    $title   =    $_POST['title'];
    $content =    $_POST['content'];
    $desc    =    $_POST['desc'];
    $cat     =    $_POST['cat'];

        $conn = mysqli_connect("localhost","root","","clean_blog");

        if(!$conn){
            die("Connection Failed : " . mysqli_connect_error());
        }

        $sql = "UPDATE `posts` SET `title`='$title', `content`='$content',`small_desc`='$desc' , `category_id` = '$cat' WHERE `id` = '$id'";

        $result = mysqli_query($conn, $sql);

        if($result){
            $_SESSION['update'] = "post Updated successfully";
            header("location:index.php?page=profile");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }

?>