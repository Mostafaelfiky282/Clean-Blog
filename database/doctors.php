<?php
$sql = "CREATE TABLE IF NOT EXISTS `doctors`(
    `id` int(11) PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `major` VARCHAR(255) NOT NULL,
    `desc` VARCHAR(255) NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `major_id` int(11),
    FOREIGN KEY (`major_id`) REFERENCES `majors`(`id`)
)";

$result = mysqli_query($conn, $sql);

// $sql = "INSERT INTO `doctors`(`name`,`major`, `desc`, `image`, `major_id`) VALUES
// ('Dr. Alice Smith', 'Cardiology', 'Specializes in heart health', 'path/to/alice_image.jpg', 1),
// ('Dr. Bob Johnson', 'Dermatology', 'Expert in skin diseases', 'path/to/bob_image.jpg', 2),
// ('Dr. Carol Williams', 'Pediatrics', 'Focuses on child care', 'path/to/carol_image.jpg', 3);
// ";

$result = mysqli_query($conn, $sql);