<?php
    include("product_database.php");
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_banner.css">
    <title>Document</title>
    
</head>
<body>
    <div class="carousel_container">
        <div class="disscount">
            <h1 class="text_disscount"> Giảm giá:</h1>
        </div>
        <div class="carousel_inner" id="carousel">
            <?php $i=1;?>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php if ($row['discount'] > 0): ?>
                        <img name="<?php echo $i ?>" class="carousel_item" src="<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php $i=$i+1;?>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Không có sản phẩm nào.</p>
            <?php endif; ?>
        </div>
        <button class="carousel_button prev" onclick="moveSlide(-1)">&#10094;</button>
        <button class="carousel_button next" onclick="moveSlide(1)">&#10095;</button>
    </div>
    
    <script src="banner.js"></script>
</body>
</html>
<?php
    mysqli_close($conn);
?>