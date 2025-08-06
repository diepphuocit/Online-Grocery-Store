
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
        $sql_comment = "CREATE TABLE IF NOT EXISTS `comments` (
            `id` INT(11) NOT NULL AUTO_INCREMENT , 
            `user_name` VARCHAR(50) NOT NULL , 
            `product_name` VARCHAR(50) NOT NULL ,
            `content` VARCHAR(300) NOT NULL ,
            `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        )ENGINE = InnoDB;";
        if (mysqli_query($conn, $sql_comment)) {
            
        }
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
    }
?>