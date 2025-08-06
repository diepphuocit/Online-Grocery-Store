<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_product.css">
    <link rel="stylesheet" href="style_header.css">
    <link rel="stylesheet" href="style_footer.css">
    <title>Thêm sản phẩm</title>
</head>
<body class = "body_form_product">
    <?php
        include("header.php");
    ?>
    <div class="container_form_product">
        <form class="add_item" action="product_in_the_server.php" method="POST" enctype="multipart/form-data">
            <div class="thetieude">
                <h1 class="themsanpham">Thêm sản phẩm</h1>
            </div>
            <div class="form-group1">
                <label id="name" class="text">Tên sản phẩm </label>
            </div>
            <div class="form-group2">
                <input type="text" id="ip_name" name="productName" placeholder=" Nước giải khát Pepsi">
            </div>

            <div class="form-group3">
                <label id="price" class="text">Giá tiền sản phẩm </label>
            </div>
            <div class="form-group4">
                <input type="text" id="ip_price" name="productPrice" placeholder=" 100000.0">
            </div>
            <div class="form-group5">
                <label for="giamgia" class="text">Giảm giá</label>
            </div>
            <div class="form-group6">
                <input name="giamgia" class="ingiamgia" type="text" placeholder="Giảm giá">
            </div>
            <div class="form-group7">
                <label id="description" class="text">Mô tả sản phẩm </label>
            </div>
            <div class="form-group8">
                <textarea id="ip_description" name="productDescription" rows="4" cols="50" placeholder=" Nước giải khát giúp giải khát nhanh chóng"> </textarea>
            </div>
            <div class="form-group9">
                <label id="image" class="text">Hình ảnh của sản phẩm </label>
            </div>
            <div class="form-group10">
                <input type="file" id="ip_image" name="productImage" accept="image/*" >
            </div>
            <div class="form-group11">
                <div class="vung1"><input type="submit" id="accept" value="Thêm sản phẩm"></div>
                <div class="vung2"> <input type="reset" id="cancel" value="Hủy"></div>
            </div>
            <div class="thongbaoloi1">
                <?php
                    if(isset($_SESSION["error"]))
                    {
                        $error = $_SESSION["error"];
                        unset($_SESSION["error"]);
                        echo "<p style=\"color:red;\">". $error ."</p>";
                        unset($error);
                    }
                    else{
                        if(isset($_SESSION["add"]))
                        {
                            $success = $_SESSION["add"];
                            unset($_SESSION["add"]);
                            echo "<p style=\"color:green;\">". $success ."</p>";
                            unset($success);
                        }
                        else{
                            echo "<p style=\"color:red;\">". "" ."</p>";
                        }
                    }
                    ?>
            </div>
        </form>
    </div>
    <?php
        include("footer.php");
    ?>
</body>
</html>