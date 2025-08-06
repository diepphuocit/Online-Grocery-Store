<?php
    session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = filter_input(INPUT_POST,"nhapten",FILTER_SANITIZE_SPECIAL_CHARS);
        $name = trim($name);
        $password = $_POST["matkhau"];
        if($name !== "" || $password !== ""){
            if(ctype_alnum($name)){
                include("login_database.php");
                    $stmt = $conn->prepare("SELECT password FROM guests WHERE user = ?");
                    $stmt -> bind_param("s",$name);
                    $stmt -> execute();
                    $stmt -> store_result();
                    if($stmt->num_rows > 0){
                        $stmt->bind_result($hash_pass);
                        $stmt->fetch();
                        if(password_verify($password, $hash_pass)){
                            $_SESSION["username"] = $name;
                            $_SESSION["type_user"] = "guest";
                            unset($_SESSION["error"]);
                            mysqli_stmt_free_result($stmt);
                            mysqli_stmt_close($stmt);
                            mysqli_close($conn);
                            header("Location: Home.php");
                        }
                        else{
                            $_SESSION["error"] = "Mật khẩu không chính xác";
                        }
                    }
                    else{
                        $stmt = $conn->prepare("SELECT password FROM staffs WHERE user = ?");
                        $stmt -> bind_param("s",$name);
                        $stmt -> execute();
                        $stmt -> store_result();
                        if($stmt->num_rows > 0){
                            $stmt->bind_result($hash_pass);
                            $stmt->fetch();
                            if(password_verify($password, $hash_pass)){
                                $_SESSION["username"] = $name;
                                $_SESSION["type_user"] = "staff";
                                unset($_SESSION["error"]);
                                mysqli_stmt_free_result($stmt);
                                mysqli_stmt_close($stmt);
                                mysqli_close($conn);
                                header("Location: Home.php");
                            }
                            else{
                                $_SESSION["error"] = "Mật khẩu không chính xác";
                            }
                        }
                        else{
                            $_SESSION["error"] = "Thông tin đăng nhập sai";
                        }
                    }
                    mysqli_stmt_free_result($stmt);
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);
            }
            else{
                $_SESSION["error"] = "Tên tài khoản không được chứa ký tự.";
            }
        }
        else{
            $_SESSION["error"] = "Bạn chưa nhập đủ thông tin.";
        }
    }
    if(isset($_SESSION["error"])){
        header("Location: login.php");
    }
?>