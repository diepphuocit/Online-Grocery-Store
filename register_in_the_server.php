<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = filter_input(INPUT_POST,"nhapten",FILTER_SANITIZE_SPECIAL_CHARS);
        $name = trim($name);
        $passwords = trim($_POST["matkhau"]);
        $confirm_pass = trim($_POST["nhaplai"]);
        $sdt = trim($_POST["sdt"]);
        $error = null;
        $check_error_sdt = false;
        if($name !== "" && $passwords !== "" && $confirm_pass !== "" && $sdt !== ""){
            if(ctype_alnum($name)){
                if(ctype_alnum($passwords) && ctype_alnum($confirm_pass)){
                    if($passwords !== $confirm_pass){
                        $_SESSION["error"] = "Mật khẩu không trùng khớp.";
                    }
                    else{
                        if(strlen($sdt) != 10){
                            $_SESSION["error"] = "Số điện thoại phải là mười số";
                        }
                        else{
                            for($i = 0;$i < strlen($sdt); $i++){
                                if(!ctype_digit($sdt[$i])){
                                    $_SESSION["error"] = "Số điện thoại không chứa ký tự";
                                    $check_error_sdt = true;
                                    break;
                                }
                            }
                            if($check_error_sdt !== true){
                                include("register_database.php");
                                $sql = "SELECT ID FROM guests WHERE user = ? OR sdt = ?";
                                $statement = mysqli_prepare($conn,$sql);
                                mysqli_stmt_bind_param($statement,"ss",$name,$sdt);
                                mysqli_stmt_execute($statement);
                                mysqli_stmt_store_result($statement);
                                if (mysqli_stmt_num_rows($statement) > 0){
                                    $_SESSION["error"] = "Tài khoản đã tồn tại";
                                    mysqli_stmt_free_result($statement);
                                    mysqli_stmt_close($statement);
                                    mysqli_close($conn);
                                }
                                else{
                                    $sql = "SELECT ID FROM staffs WHERE user = ? OR sdt = ?";
                                    $statement = mysqli_prepare($conn,$sql);
                                    mysqli_stmt_bind_param($statement,"ss",$name,$sdt);
                                    mysqli_stmt_execute($statement);
                                    mysqli_stmt_store_result($statement);
                                    if (mysqli_stmt_num_rows($statement) > 0){
                                        $_SESSION["error"] = "Tài khoản đã tồn tại";
                                    }
                                    else{
                                        $hash_pass = password_hash($passwords,PASSWORD_DEFAULT);
                                        $sql = "INSERT INTO guests (user,password,sdt) VALUES (?,?,?)";
                                        $statement = mysqli_prepare($conn,$sql);
                                        mysqli_stmt_bind_param($statement,"sss",$name,$hash_pass,$sdt);
                                        if(mysqli_stmt_execute($statement)){
                                            $_SESSION["success"] = "successed";
                                            unset($_SESSION["error"]);
                                            mysqli_stmt_free_result($statement);
                                            mysqli_stmt_close($statement);
                                            mysqli_close($conn);
                                            header("login.php");
                                        }
                                        else{
                                            mysqli_stmt_free_result($statement);
                                            mysqli_stmt_close($statement);
                                            mysqli_close($conn);
                                            $_SESSION["error"] = "Đã xảy ra lỗi, vui lòng thử lại";
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                else{
                    $_SESSION["error"] = "Mật khẩu không được chứa ký tự.";
                }
            }
            else{
                $_SESSION["error"] = "Tên tài khoản không được chứa ký tự.";
            }
        }
        else{
            $_SESSION["error"] = "Bạn chưa nhập đủ thông tin.";
        }
    }
    header("Location: register.php");
?>