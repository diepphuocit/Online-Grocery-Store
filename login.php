<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styleform.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_header.css"> 
    <link rel="stylesheet" href="style_footer.css">
    <title>Đăng nhập</title>
</head>
<body>
    <?php
        include ("header.php");
    ?>
    <div class="khung_form">
            <div class="formnhapki">
                <form method="POST" action="login_in_the_server.php">
                    <div class="tieudedangnhap">
                        <h2>Đăng nhập</h2>
                    </div>
                    <div class="dntentk">
                        <label>Tên tài khoản:</label>
                    </div>
                    <div class="dnnhaptk">
                        <input type="text" name="nhapten" class="indntk">
                    </div>
                    <div class="dntenmk">
                        <label>Mật khẩu:</label>
                    </div>
                    <div class="dnnhapmk">
                        <input type="password" name="matkhau" class="indnmk">
                    </div>
                    <div class="dngui">
                        <input type="submit" value="Đăng nhập" class="indngui">
                    </div>
                    <div class="trangdangki">
                        <a href="register.php" class="linkdn">Bạn chưa có tài khoản?</a>
                    </div>
                    <div class="loi2">
                        <?php
                            if(isset($_SESSION["error"]))
                            {
                                $error = $_SESSION["error"];
                                unset($_SESSION["error"]);
                                echo "<p style=\"color:red;\">". $error ."</p>";
                                unset($error);
                            }
                            else{
                                echo "<p style=\"color:red;\">". "" ."</p>";
                            }
                        ?>
                    </div>
                </form>
            </div>
    </div>
    <?php
        include ("footer.php");
    ?>
</body>
</html>