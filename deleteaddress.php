<?php

    include('dbconnect.php');
    session_start();

    $user_id = $_POST['user_id'];
    $sql = "DELETE FROM shipping_address WHERE user_id = '$user_id'";
    $result = mysqli_query($conn,$sql);

    if($result){
        $_SESSION['deleteaddress'] = 'ลบที่อยู่สำเร็จ';
        header("Location:cart.php");
    }else{
        $_SESSION['deleteaddress'] = 'ลบที่อยู่ไม่สำเร็จ เกิดข้อผิดพลาด';
        header("Location:cart.php");
    }

?>