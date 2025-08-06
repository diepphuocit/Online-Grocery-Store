<?php
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "taphoa_db";
    $connect = "";
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
    if (!$conn) {
        die("Kết nối thất bại" .  mysqli_connect_error());
    } 
    else {
        $sql_product = "CREATE TABLE IF NOT EXISTS `products` (
                `id` INT(11) NOT NULL AUTO_INCREMENT , 
                `name` VARCHAR(50) NOT NULL , 
                `price` INT(11) DEFAULT NULL,
                `description` text NOT NULL,
                `discount` INT(11) NOT NULL,
                `image` varchar(255) DEFAULT NULL,
            PRIMARY KEY (`id`), UNIQUE (`name`)
        )ENGINE = InnoDB;";
        if (mysqli_query($conn, $sql_product)) {
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
    }
?>