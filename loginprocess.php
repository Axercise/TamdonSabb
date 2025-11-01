<?php

    include('dbconnect.php');
    session_start();

    $user = $_POST['username'];
    $pass = $_POST['password'];
    // check query
    $sql = "SELECT * FROM users WHERE username = '$user'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        if($pass == $row['password']){
            if($row['user_type'] == 'Admin'){
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_type'] = $row['user_type'];
                $_SESSION['annouced'] = "เข้าสู่ระบบเเอดมิน";
                header("Location:adminindex.php");
                exit();
            }elseif($row['user_type'] == 'Customer'){
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_type'] = $row['user_type'];
                $_SESSION['annouced'] = "เข้าสู่ระบบผู้ใช้งาน";
                header("Location:index.php");
                exit();
            }else{
                
                $_SESSION['annouced'] = "เข้าสู่ระบบไม่สำเร็จ";
                header("Location:login.php");
            }
        }else{
            $_SESSION['annouced'] = "เข้าสู่ระบบไม่สำเร็จ";
            header("Location:login.php");
        }    
        
        }else{
            $_SESSION['annouced'] = "เข้าสู่ระบบไม่สำเร็จ";
            header("Location:login.php");
        }

    

?>