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
    <title>Đăng ký</title>
</head>
<body>
    <?php
        include ("header.php");
    ?>
    <div class="khung_form">
        <div class="formdangki">
            <form method="POST" action="register_in_the_server.php" class="form1">
                <div class="tieudedangki">
                    <h2 id="thetieudedangki">Đăng ký</h2>
                </div>
                <div class="dktentk">
                    <label id="lbltendk">Tên tài khoản: </label>
                </div>
                <div class="dknhaptk">
                    <input type="text" name="nhapten" class="indktk">
                </div>
                <div class="dktenmk">
                    <label id="lblmatkhau">Mật khẩu:</label>
                </div>
                <div class="dknhapmk">
                    <input type="password" name="matkhau" class="indkmk">
                    <div class="mat"></div>
                </div>
                <div class="dktenlmk">
                    <label>Nhập lại mật khẩu:</label>
                </div>
                <div class="dknhaplmk">
                    <input type="password" name="nhaplai" class="indklmk">
                    <div class="mat1"></div>
                </div>
                <div class="dksdt">
                    <label>Số điện thoại:</label>
                </div>
                <div class="dknhapsdt">
                    <input type="text" name="sdt" class="indksdt">
                </div>
                <div class="dkgui">
                    <input type="submit" name="dk" value="Đăng ký" class="indkgui">
                </div>
                <div class="trangdangnhap">
                    <a href="login.php" class="linkdangnhap">Bạn đã có tài khoản?</a>
                </div>
                <div class="loi1">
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
        <div>
            <?php
                if(empty($_SESSION["error"])){
                    if(isset($_SESSION["success"])){
                        unset($_SESSION["success"]);
                        echo "<div class='thongbao'>
                                <div class='chu'>
                                    <p class='hien1'>
                                         Chúc mừng bạn đã đăng ký thành công! 
                                    </p>
                                    <p class='hien'>
                                         Tự động đăng nhập sau 5
                                    </p>
                                </div>
                                <div class= 'anh'>
                                    <img src= 'contents\Gigi.jpg' width='400' height= '300' >
                                </div>
                            </div>
                            <script src='count.js'></script>";
                    }
                }
            ?>
        </div>
    </div>
    <?php
        include ("footer.php");
    ?>
</body>
</html>