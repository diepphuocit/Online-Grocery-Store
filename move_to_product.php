<?php
    session_start();
    if (isset($_GET["name"])) {
        $_SESSION["product_name"] = $_GET["name"];
    }
?>