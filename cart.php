<?php
    session_start();
    include("pay_database.php");
    $sql = "SELECT * FROM orders";
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_cart.css">
    <link rel="stylesheet" href="style_header.css"> 
    <link rel="stylesheet" href="style_footer.css">
    <title>Giỏ Hàng</title>
</head>
<body>
    <?php
        include ("header.php");
    ?>
    <div class="container">
        <div class="thong_bao">
            <?php
                if(isset($_SESSION["buy"]))
                {
                    echo "<script src='buy_success.js'></script>";
                    $buy = $_SESSION["buy"];
                    unset($_SESSION["buy"]);
                    echo "<p>". $buy ."</p>";
                    echo "<img src= 'contents/bought.jpg' witdh = '300' height='200'>";
                    unset($buy);
                }
            ?>
        </div>
        <div class="content_container">
                <div class="header_content">
                    <label class="hinhanh">Hình ảnh</label>
                    <label class="sanpham">Sản phẩm</label>
                    <label class="dongia">Đơn giá</label>
                    <label >Số lượng</label>
                    <label>Giá tiền</label>
                </div>
                <?php $i=1;?>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php if(isset($_SESSION["username"]) && $_SESSION["username"] === $row["guest_name"]):?>
                            <div class="added_product">
                                <div class="product_img">
                                    <img src="<?php echo $row['image'];?>" alt="<?php echo $row['product_name'];?>" class="bieu_tuong_hinh_anh">
                                </div>
                                <div class="product_name pro">
                                    <label class="noidung1"><?php echo $row['product_name'];?></label>
                                </div>
                                <div class="product_price pro">
                                    <label class="noidung2"> <?php echo number_format($row['price']); ?></label>
                                </div>
                                <div class="product_quantity pro">
                                    <label class="noidung3"> <?php echo $row['quantity'];?> </label>
                                </div>
                                <div class="last_price pro">
                                    <label class="noidung4"> <?php echo number_format($row['price']*$row['quantity']); ?> </label>
                                </div>
                                <div class="product_edit pro">
                                    <button id="<?php echo $row['id'];?>" name="<?php echo $row['product_name'];?>" class="btn_buy"  onclick='mua_sanpham(this)'>Mua ngay</button>
                                    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
                                    <script src="cart.js"></script>
                                </div>
                            </div>
                        <?php endif;?>
                    <?php endwhile;?>
                <?php endif; ?>
        </div>
    </div>
    <?php
        include ("footer.php");
    ?>
</body>
</html>
<?php
    mysqli_close($conn);
?>