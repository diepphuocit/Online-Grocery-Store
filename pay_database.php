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
        $sql_orders = "CREATE TABLE IF NOT EXISTS `orders` (
            `id` INT(11) NOT NULL AUTO_INCREMENT , 
            `guest_name` VARCHAR(50) NOT NULL , 
            `product_name` VARCHAR(225) NOT NULL ,
            `image` VARCHAR(225) NOT NULL ,
            `price` INT(11) DEFAULT NULL,
            `quantity` INT(11) NOT NULL,
            `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        )ENGINE = InnoDB;";
        if (mysqli_query($conn, $sql_orders)) {
            
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
    }
?>