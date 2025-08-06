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
                `sdt` VARCHAR(10) NOT NULL ,
                `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`), UNIQUE (`user`)
            )ENGINE = InnoDB;";
        $sql_staff = "CREATE TABLE IF NOT EXISTS `staffs` (
                `id` INT(11) NOT NULL AUTO_INCREMENT , 
                `user` VARCHAR(50) NOT NULL , 
                `password` CHAR(60) NOT NULL , 
                `sdt` VARCHAR(10) NOT NULL ,
                `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`), UNIQUE (`user`)
        )ENGINE = InnoDB;";
        $sql_product = "CREATE TABLE IF NOT EXISTS `products` (
                `id` INT(11) NOT NULL AUTO_INCREMENT , 
                `name` VARCHAR(50) NOT NULL , 
                `price` INT(11) DEFAULT NULL,
                `discount` INT(11) NOT NULL,
                `description` text DEFAULT NULL,
                `image` varchar(255) DEFAULT NULL,
            PRIMARY KEY (`id`), UNIQUE (`name`)
        )ENGINE = InnoDB;";
        $sql_orders = "CREATE TABLE IF NOT EXISTS `orders` (
            `id` INT(11) NOT NULL AUTO_INCREMENT , 
            `guest_name` VARCHAR(50) NOT NULL , 
            `product_name` VARCHAR(50) NOT NULL ,
            `image` VARCHAR(225) NOT NULL ,
            `price` INT(11) DEFAULT NULL,
            `quantity` INT(11) NOT NULL,
            `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        )ENGINE = InnoDB;";
        $sql_comment = "CREATE TABLE IF NOT EXISTS `comments` (
            `id` INT(11) NOT NULL AUTO_INCREMENT , 
            `user_name` VARCHAR(50) NOT NULL , 
            `product_name` VARCHAR(50) NOT NULL ,
            `content` VARCHAR(300) NOT NULL ,
            `when` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        )ENGINE = InnoDB;";
        if (mysqli_query($conn, $sql_guest)) {
            
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
        if (mysqli_query($conn, $sql_staff)) {
            $path = "contents\staff_accounts.txt";
            if (($handle = fopen($path, "r")) !== false) {
                while (($line = fgets($handle)) !== false) {
                    $data = explode(" ", trim($line));
                    if (count($data) == 3) {
                        $name = $data[0];
                        $password = $data[1];
                        $sdt = $data[2];
                        $sql = "SELECT ID FROM staffs WHERE user = ? OR sdt = ?";
                        $statement = mysqli_prepare($conn,$sql);
                        mysqli_stmt_bind_param($statement,"ss",$name,$sdt);
                        mysqli_stmt_execute($statement);
                        mysqli_stmt_store_result($statement);
                        if (mysqli_stmt_num_rows($statement) === 0){
                            $hash_pass = password_hash($password,PASSWORD_DEFAULT);
                            $sql = "INSERT INTO staffs (user,password,sdt) VALUES (?,?,?)";
                            $statement = mysqli_prepare($conn,$sql);
                            mysqli_stmt_bind_param($statement,"sss",$name,$hash_pass,$sdt);
                            if (mysqli_stmt_execute($statement)) {
                                mysqli_stmt_free_result($statement);
                                mysqli_stmt_close($statement);
                            } else {
                                echo "Lỗi: " . $sql . "<br>" . $conn->error;
                            }
                        }
                    }
                }
                fclose($handle);
            } 
            else {
                echo "Không thể mở file.";
            }
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
        
        if (mysqli_query($conn, $sql_product)) {
            
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
        if (mysqli_query($conn, $sql_orders)) {
            
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
        if (mysqli_query($conn, $sql_comment)) {
            
        } 
        else {
            echo "Lỗi: " . mysqli_error($conn) . "<br>";
        }
    }
    $conn->close();
?>