<header id="menu_sidebar">
        <div class="nested1">
            <div class="LOGO"><a href="Home.php" class="thea" ><img class="logo" src="IMG/LOGO/logo.webp"></a></div>
            <div class="NAME"><a href="Home.php" class="shop_name a1">Tạp hóa  Wendigo</a></div>
            <div class="HOME"><a href="Home.php" class="thea a2">Trang chủ</a></div>
            <div class="CONTACT"><a href="about.php" class="thea a3">Liên hệ</a></div>
        </div>
            <form class="nested2" action="" method="POST" onsubmit="timkiem(event)">
                <div class="nes2">
                    <div class="search">
                        <input type="text" class="search_bar" name="search_bar" placeholder="Tìm kiếm">
                    </div>  
                    <div class="search_icon" >
                        <input type="submit" class="icon_search" value="Tìm kiếm">
                    </div>
                    <div class="shopping_cart_icon"> 
                        <a href="cart.php" class="thea thea1"><img class="img_shopping_cart" src="IMG/LOGO/shopping_cart.png"></a>
                    </div>
                </div>
            </form>
        <?php
            if(empty($_SESSION["username"])){
                echo "<div class= 'nested3'>
                            <ul class='theul2'>
                                <li class='item7'><a href='login.php' class='thea shop_name'>Đăng nhập</a></li>
                                <li class='item8'><a href='register.php' class='thea shop_name'>Đăng ký</a></li>
                            </ul>
                        </div>";
            }
            else{
                echo "<div class= 'nested3'>
                            <ul class='theul2'>
                                <li class='item7'>Xin chào " . $_SESSION["username"] . "</li>
                                <li class='item8'><label class='thea shop_name' onclick='logout()'>Đăng xuất</label></li>
                            </ul>
                        </div>
                        <script src='header.js'></script>";
            }
        ?>
        <script src="header.js"></script>
</header>
