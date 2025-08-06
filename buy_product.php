<?php
    session_start();
    if (isset($_GET["name"]) && isset($_GET["id"])){
        include("pay_database.php");
        $guest_name = $_SESSION["username"];
        $product_name = $_GET["name"];
        $id = $_GET["id"];
        $sql = "DELETE FROM orders WHERE product_name = ? AND id = ? AND guest_name = ?";
        $statement = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($statement, "sss", $product_name,$id,$guest_name);
        mysqli_stmt_execute($statement);
        $_SESSION["buy"] = "Sản phẩm đã được mua!";
        mysqli_stmt_free_result($statement);
        mysqli_stmt_close($statement);
        mysqli_close($conn);
    }
?>