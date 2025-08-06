<?php
    include("product_database.php");
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
?>
<div class="container_product">
    <div class="sp">
       <div class="sp_1"> <h1 class="text_sp">Sản phẩm:</h1></div>
       <div class="sp_2"> <?php if(isset($_SESSION["type_user"]) && $_SESSION["type_user"] === "staff"){
            echo "<div class='add_product'>
                    <a href='product.php'><p class='text'>+ Thêm sản phẩm</p></a>  
                </div>";
            }
        ?></div>
    </div>
    <div class="khung">
        <?php $i=1;?>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="san_pham" name="<?php echo htmlspecialchars($row['name']); ?>">
                    <?php if(isset($_SESSION["type_user"]) && $_SESSION["type_user"] === "staff"){
                        echo "<div class='btn_delete'>
                                <button id ='". $row['id']."'class='btn' name='" . $row['name'] . "' onclick='xuly_sanpham(this)'>x</button>
                                <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
                                <script src='content.js'></script>
                            </div>";
                    } 
                    ?>
                    <div class="product_infor" name="<?php echo htmlspecialchars($row['name']); ?>" onclick="chuyentrang(this)">
                        <div>
                            <img class="image_product" src="<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        </div>
                        <div>
                            <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                            <p>
                                Giá:
                                <?php if (number_format($row['discount'] > 0)): ?>
                                    <?php echo number_format($row['price']-($row['price']*($row['discount']/100))); ?> VNĐ</p>
                                <?php else:?>
                                    <?php echo number_format($row['price']); ?> VNĐ</p>
                                <?php endif;?>
                            <p class="description-container">
                                Giảm giá:
                                <?php if (number_format($row['discount'] > 0)): ?>
                                    <?php echo number_format($row['discount']) . '%'; ?>
                                <?php endif;?>
                            </p>
                        </div>
                    </div>
                       
                    
                </div>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script src="content.js"></script>
                <?php $i=$i+1;?>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Không có sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</div>

<script src="content.js">  
</script>
<?php
    mysqli_close($conn);
?>
