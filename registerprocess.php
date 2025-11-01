<?php

    include('dbconnect.php');

    $user = $_POST['username'];
    $pass = $_POST['password'];
    $email = $_POST['email'];

    $check_query = "SELECT * FROM users WHERE email ='$email' OR username = '$user'";
    $result = mysqli_query($conn,$check_query);

    if(mysqli_num_rows($result)){
        $_SESSION['annouced'] = 'อีเมล์ หรือ ชื่อผู้ใช้งาน มีคนใช้ไปเเล้วๅ';
        header("Location:register.php");
    }else{
        $sql = "INSERT INTO users (username,password,email) VALUES ('$user','$pass','$email')";
        $result = mysqli_query($conn,$sql);
        if ($result) {
            $_SESSION['annouced'] = 'สมัครสมาชิกเรียบร้อยเเล้ว';
            header("Location:login.php");
        } else {
            $_SESSION['annouced'] = 'เกิดข้อผิดพลาด';
            header("Location:register.php");
        }
    }

?>