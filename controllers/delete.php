<?php
session_start();
$id = $_GET['id'];
$conn = mysqli_connect("localhost","root","","clean_blog");
        if(!$conn){
            die("Connection Failed : " . mysqli_connect_error());
        }
        $sql = "DELETE FROM `posts` WHERE `ID` = '$id'";

$result = mysqli_query($conn,$sql);

if ($result) {
    $_SESSION['delete'] ="post deleted successfully";
    header("location:index.php?page=profile");
} else {
    echo "Error deleting record: ";
}