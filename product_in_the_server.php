<?php 
    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_FILES["productImage"]) && !empty($_FILES["productImage"]["name"])){
            $name = filter_input(INPUT_POST,"productName",FILTER_SANITIZE_SPECIAL_CHARS);
            $price = filter_input(INPUT_POST,"productPrice",FILTER_SANITIZE_SPECIAL_CHARS);
            $discount = filter_input(INPUT_POST,"giamgia",FILTER_SANITIZE_SPECIAL_CHARS);
            $description = filter_input(INPUT_POST,"productDescription",FILTER_SANITIZE_SPECIAL_CHARS);
            $image = $_FILES["productImage"]["name"];
            $check_number = false;
            $dir = "uploads/";
            $file = $dir . basename($image);
            if($name !== "" && $price !== "" && $description !== "" && $discount !== ""){
                include("product_database.php");
                $sql = "SELECT ID FROM products WHERE name = ?";
                $statement = mysqli_prepare($conn,$sql);
                mysqli_stmt_bind_param($statement,"s",$name);
                mysqli_stmt_execute($statement);
                mysqli_stmt_store_result($statement);
                if (mysqli_stmt_num_rows($statement) > 0){
                    $_SESSION["error"] = "Tên sản phẩm đã tồn tại";
                }
                else{
                    for($i = 0;$i < strlen($price); $i++){
                        if(!ctype_digit($price[$i])){
                            $_SESSION["error"] = "Giá tiền không chứa ký tự đặc biệt";
                            $check_number = true;
                            break;
                        }
                    }
                    if($check_number !== true){
                        for($i = 0;$i < strlen($discount); $i++){
                            if(!ctype_digit($discount[$i])){
                                $_SESSION["error"] = "Giảm giá không chứa ký tự đặc biệt";
                                $check_number = true;
                                break;
                            }
                        }
                        if($check_number !== true){
                            if(move_uploaded_file($_FILES["productImage"]["tmp_name"], $file)){
                                $basic_name = html_entity_decode($name,$flag = ENT_COMPAT, $encoding = "UTF-8");
                                $basic_description = html_entity_decode($description,$flag = ENT_COMPAT, $encoding = "UTF-8");
                                $sql = "INSERT INTO products (name,price,discount,description,image) VALUES (?,?,?,?,?)";
                                $statement = mysqli_prepare($conn,$sql);
                                mysqli_stmt_bind_param($statement,"sddss",$basic_name,$price,$discount,$basic_description,$file);
                                if(mysqli_stmt_execute($statement)){
                                    mysqli_stmt_free_result($statement);
                                    mysqli_stmt_close($statement);
                                    mysqli_close($conn);
                                    $_SESSION["add"] = "Đã thêm sản phẩm thành công";
                                    header("Location: product.php");
                                }
                                else{
                                    $_SESSION["error"] = "Đã xảy ra lỗi, vui lòng thử lại";
                                }
                            }
                            else{
                                $_SESSION["error"] = "Lỗi tải ảnh";
                            }
                        }
                    }
                }
                mysqli_stmt_free_result($statement);
                mysqli_stmt_close($statement);
                mysqli_close($conn);
            }
            else{
                $_SESSION["error"] = "Bạn chưa nhập đủ thông tin.";
            }
        }
        else{
            $_SESSION["error"] = "Bạn chưa nhập đủ thông tin.";
        }
    }
    if(isset($_SESSION["error"])){
        header("Location: product.php");
    }
?>