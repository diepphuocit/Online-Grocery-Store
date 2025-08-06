<?php
    session_start();
    if (isset($_GET["name"]) && isset($_GET["id"])){
        include("product_database.php");
        $name = $_GET["name"];
        $id = $_GET["id"];
        $sql = "DELETE FROM products WHERE name = ? AND id = ? ";
        $statement = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($statement, "ss", $name,$id);
        mysqli_stmt_execute($statement);
        mysqli_stmt_free_result($statement);
        mysqli_stmt_close($statement);
        mysqli_close($conn);
    }
?>