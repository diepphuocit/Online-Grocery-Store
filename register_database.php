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
        $sql_guest = "CREATE TABLE IF NOT EXISTS `guests` (
                `id` INT(11) NOT NULL AUTO_INCREMENT , 
                `user` VARCHAR(50) NOT NULL , 
                `password` CHAR(60) NOT NULL , 
                `sdt` VARCHAR(60) NOT NULL ,
                `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`), UNIQUE (`user`)
            )ENGINE = InnoDB;";
        if (mysqli_query($conn, $sql_guest)) {
           
        } else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }       
    }
?>