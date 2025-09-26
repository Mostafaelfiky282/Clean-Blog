<?php
define("BASE_PATH" , __DIR__  . DIRECTORY_SEPARATOR);
$conn = mysqli_connect("localhost","root","");

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS `vcare`";
$result = mysqli_query($conn, $sql);

if($result){
    mysqli_close($conn);
    $conn = mysqli_connect("localhost","root","","vcare");
    if(!$conn){
        die("Connection Failed : " . mysqli_connect_error());
    }
}

require_once BASE_PATH . "doctors.php";
require_once BASE_PATH . "messages.php";
require_once BASE_PATH . "bookings.php";
require_once BASE_PATH . "users.php";
require_once BASE_PATH . "majors.php";
require_once BASE_PATH . "settings.php";