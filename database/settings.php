<?php 
$sql = "CREATE TABLE IF NOT EXISTS `settings` (
`id` int(11) PRIMARY KEY AUTO_INCREMENT,
`site_name` varchar(255) NOT NULL, 
`logo` varchar(255) NOT NULL,
`home_title` varchar(255) NOT NULL,
`about_title` varchar(255) NOT NULL,
`about_content` TEXT NOT NULL, 
`contact_title` varchar(255) NOT NULL,
`facebook` varchar(255) NOT NULL,
`linkedin` varchar(255) NOT NULL,
`github` varchar(255) NOT NULL
)";

$result = mysqli_query($conn, $sql);   

$sql = "INSERT INTO `settings`(`site_name`, `logo`, `home_title`, `about_title`, `about_content`, `contact_title`, `facebook`, `linkedin`, `github`) 
VALUES('CLEAN BLOG','logo.png','Home Page','About Page','Man must explore, and this is exploration at its greatest','Contact Page','www.facebook.com','www.linkedin.com','www.github.com')";

$result = mysqli_query($conn, $sql);     