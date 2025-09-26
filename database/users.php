<?php
$sql = "CREATE TABLE IF NOT EXISTS `users`(
    `id` int(11) PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL
)";

$result = mysqli_query($conn, $sql);
