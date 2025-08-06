<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $user_name = filter_input(INPUT_POST,"name",FILTER_SANITIZE_SPECIAL_CHARS);
        $product_name = $_POST["gui"];
        $content = filter_input(INPUT_POST,"binhluan",FILTER_SANITIZE_SPECIAL_CHARS);
        $dem = str_word_count($content);
        if($user_name !== "" && $product_name !== "" && $content !== ""){
            if($dem <= 300)
            {
                include("comment_database.php");
                $sql = "INSERT INTO comments (user_name,product_name,content) VALUES (?,?,?)";
                $statement = mysqli_prepare($conn,$sql);
                $basic_user_name = html_entity_decode($user_name,$flag = ENT_COMPAT, $encoding = "UTF-8");
                $basic_product_name = html_entity_decode($product_name,$flag = ENT_COMPAT, $encoding = "UTF-8");
                mysqli_stmt_bind_param($statement,"sss",$basic_user_name,$basic_product_name,$content);
                if(mysqli_stmt_execute($statement)){
                    $_SESSION["comment"] = "successed";
                    unset($_SESSION["error"]);
                    mysqli_stmt_free_result($statement);
                    mysqli_stmt_close($statement);
                    mysqli_close($conn);
                    header("Location: product_info.php");
                }
                else{
                    mysqli_stmt_free_result($statement);
                    mysqli_stmt_close($statement);
                    mysqli_close($conn);
                    $_SESSION["error"] = "Đã xảy ra lỗi, vui lòng thử lại";
                }
            }
            else{
                $_SESSION["error"] = "Bình luận của bạn hơn 300 từ rồi chill!";
            }
        }
        if(isset($_SESSION["error"])){
            header("Location: product_info.php");
        }
    }
?>