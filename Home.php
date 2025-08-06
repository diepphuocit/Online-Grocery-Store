<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_header.css"> 
    <link rel="stylesheet" href="style_footer.css">
    <link rel="stylesheet" href="style_content.css">
    <link rel="stylesheet" href="style_product.css">
    <title>Home</title>
</head>
<body>
    <?php
        include ("database.php");
        include ("header.php");
        include ("banner.php");
        include ("content.php");
        include ("footer.php");
    ?>
</body>
</html>