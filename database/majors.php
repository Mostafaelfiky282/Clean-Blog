<?php
$sql = "CREATE TABLE IF NOT EXISTS `majors`(
    `id` int(11) PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL
)";

$result = mysqli_query($conn, $sql);


// $sql = "INSERT INTO `majors`(`name`) VALUES
// ('Cardiology '),
// ('Dermatology '),
// ('Neurology ')";

$result = mysqli_query($conn, $sql);