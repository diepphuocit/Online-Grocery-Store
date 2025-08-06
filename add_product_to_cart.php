<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_SESSION["type_user"]) && $_SESSION["type_user"] === "guest"){
            if(isset($_SESSION["username"])){
                $product_name = $_SESSION["product_name"];
                $quantity = $_POST["quantity"];
                include("product_database.php");
                $sql = "SELECT * FROM products WHERE name = ?";
                $statement = mysqli_prepare($conn,$sql);
                mysqli_stmt_bind_param($statement,"s",$product_name);
                mysqli_stmt_execute($statement);
                $result = mysqli_stmt_get_result($statement);
                if (mysqli_num_rows($result) > 0){
                    $row = $result->fetch_assoc();
                    $guest_name = $_SESSION["username"];
                    $price = ($row["price"] - ($row["price"] * ($row["discount"] / 100)));
                    $final_price = round($price);
                    $image = $row["image"];
                    mysqli_stmt_free_result($statement);
                    mysqli_stmt_close($statement);
                    mysqli_close($conn);
                    include("pay_database.php");
                    $sql = "INSERT INTO orders (guest_name,product_name,image,price,quantity) VALUES (?,?,?,?,?)";
                    $statement = mysqli_prepare($conn,$sql);
                    mysqli_stmt_bind_param($statement,"sssdd",$guest_name,$product_name,$image,$final_price,$quantity);
                    if(mysqli_stmt_execute($statement)){
                        mysqli_stmt_free_result($statement);
                        mysqli_stmt_close($statement);
                        mysqli_close($conn);
                        $_SESSION["success"] = "Đã thêm vào giỏ hàng";
                        header("Location: product_info.php");
                    }
                }
            }
            else{
                header("Location: login.php");
            }
        }
        elseif(isset($_SESSION["type_user"]) && $_SESSION["type_user"] === "staff"){
            $_SESSION["error"] = "Quản trị không được đặt hàng";
            header("Location: product_info.php");
        }
        else{
            header("Location: login.php");
        }
    }
?>