<?php
    session_start();
    if (isset($_GET["name"]) && isset($_GET["id"])){
        include("comment_database.php");
        $name = $_GET["name"];
        $id = $_GET["id"];
        $sql = "DELETE FROM comments WHERE product_name = ? AND id = ? ";
        $statement = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($statement, "ss", $name,$id);
        mysqli_stmt_execute($statement);
        mysqli_stmt_free_result($statement);
        mysqli_stmt_close($statement);
        mysqli_close($conn);
    }
?>