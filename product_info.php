<head>
    <link rel="stylesheet" href="style_product.css">
    <link rel="stylesheet" href="style_header.css">
    <link rel="stylesheet" href="style_footer.css">
</head>
<body>
    <?php
        session_start();
        include("header.php");
    ?>
    <?php
        if(isset($_SESSION["product_name"])){
            $name = $_SESSION["product_name"];
            include("product_database.php");
            $sql = "SELECT * FROM products WHERE name = ?";
            $statement = mysqli_prepare($conn,$sql);
            mysqli_stmt_bind_param($statement,"s",$name);
            mysqli_stmt_execute($statement);
            $result = mysqli_stmt_get_result($statement);
            if ($row = mysqli_fetch_assoc($result)){
                $image = $row["image"];
                $price = $row["price"];
                $discount = $row["discount"];
                $description = $row["description"];
            }
            mysqli_stmt_free_result($statement);
            mysqli_stmt_close($statement);
            mysqli_close($conn);
        }
    ?>
    <div class="main">
            <div class="hinhanh">
                <img src= "<?php echo $image?>" class="imgsd" alt="Hình ảnh sản phẩm">
            </div>
            <div class="thongtin">
                <div class="product_name">
                    <h2 class="tensp"><?php echo $name?></h2>
                </div>
                <div class="price">
                    <p class="chu"><b>Giá gốc:</b> <?php echo number_format($row['price']);?> VND</p>
                </div>
                <div class="last_price">
                    <p class="chu"><b>Giá hiện tại:</b>
                        <?php if (number_format($row['discount'] > 0)): ?>
                            <?php echo number_format($row['price']-($row['price']*($row['discount']/100))); ?> VNĐ
                        <?php else:?>
                            <?php echo number_format($row['price']); ?> VNĐ
                        <?php endif;?>
                    </p>
                </div>
                <div class="discount">
                    <p class="chu"><b>Giảm giá:</b>
                        <?php if (number_format($row['discount'] > 0)): ?>
                            <?php echo number_format($row['discount']) . '%'; ?>
                        <?php else:?>
                            <?php echo "0%"?>
                        <?php endif;?>
                    </p>
                </div>
                <div class="description">
                    <p class="chu"><b>Mô tả: </b>
                        <?php echo $description; ?>
                    </p>
                </div>
            </div>
    </div>
    <div class="vung_chua_them_gio_hang">
        <form action="add_product_to_cart.php" method="POST">
            <div id = "buy-amount"> 
                        <button type="button" class="minus-btn" onclick="handleMinus()">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                            </svg>              
                        </button>
                        <input type="text" name="quantity" id="amount" value ="1" readonly>
                        <button type="button" class="plus-btn" onclick="handlePlus()">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                         </svg>
                        </button>
                        <script src="script.js"></script>
            </div>
            <div class="gui-gio-hang">
                <button class = "Add" type="submit" name = "nhan" >
                    <span>+ Giỏ Hàng</span>
                </button>
            </div>
        </form>
    </div>
    <div class="thong_bao_gio_hang">
       <?php
            if(isset($_SESSION["error"]))
            {
                if($_SESSION["error"] === "Quản trị không được đặt hàng")
                {
                    echo "<script src='add_error.js'></script>";
                    $error = $_SESSION["error"];
                    unset($_SESSION["error"]);
                    echo "<p>". $error ."</p>";
                    echo "<img src= 'contents/not_good.jpg' witdh = '300' height='200'>";
                    unset($error);
                }
            }
            else{
                if(isset($_SESSION["success"])){
                    echo "<script src='add_success.js'></script>";
                    $success = $_SESSION["success"];
                    unset($_SESSION["success"]);
                    echo "<p>". $success ."</p>";
                    echo "<img src= 'contents/good.jpg' witdh = '300' height='200'>";
                    unset($success);
                }
            }
        ?>
    </div>
    <div class='thong_bao_binh_luan'>
        <?php
            if(isset($_SESSION["error"]))
            {
                if($_SESSION["error"] !== "Quản trị không được đặt hàng")
                {
                    $error = $_SESSION["error"];
                    unset($_SESSION["error"]);
                    echo "
                        <img src= 'contents/punch.gif'>
                        <p> $error </p> 
                    ";
                    echo "<script src='comment_error.js'></script>";
                }
            }
        ?>
    </div>
    <div class="comment_area">
        <h3>Bình luận:</h3>
        <div class="comments">
            <?php
                include("comment_database.php");
                $sql = "SELECT * FROM comments";
                $result = $conn->query($sql);
            ?>
            <?php $i=1;?>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()):?>
                    <?php if(isset($_SESSION["product_name"]) && $_SESSION["product_name"] === $row["product_name"]):?>
                        <?php
                            echo "<div>";
                            if (isset($_SESSION["type_user"]) && $_SESSION["type_user"] === "staff") {
                                echo "<button class='nutbam' id='" . $row['id'] . "' name='" . $row['product_name'] . "' onclick='btn_delete(this)'>x</button>";
                                echo "<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>";
                                echo "<script src='delete_comment.js'></script>";
                            }
                            echo "<p><b>". $i .". " . $row['user_name'] . ":</b></p>";
                            echo "<p>" . $row['content'] . "</p>";
                            echo "</div>";
                        ?>
                    <?php endif; ?>
                    <?php $i++;?>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Chưa có bình luận nào.</p>
            <?php endif; ?>
        </div>   
    </div>
    
    <?php if(isset($_SESSION["username"])):?>
        <div>
            <form action="comment_in_the_server.php" method="POST">
                <div class="khungbinhluan">
                    <div class="guest_name">
                        <p name="ten" class="ten"><B><?php echo $_SESSION["username"] . ":"; ?></B> </p>
                        <input type="hidden" name="name" value= "<?php echo $_SESSION['username'];?>">
                    </div>
                    <div class="user_comment">
                        <textarea name = "binhluan" id="comment" placeholder="Viết bình luận..."  class="comment"></textarea>                       
                    </div>
                    <div class="user_enter">
                        <button class="nutgui" name="gui" type="submit" value= "<?php echo $_SESSION["product_name"];?>">Gửi bình luận</button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?>
    <?php
        include("footer.php");
    ?>
</body>