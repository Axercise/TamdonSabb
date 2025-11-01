<?php

    include("dbconnect.php");
    session_start();

    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    $sql = "UPDATE orders SET order_status = '$order_status' WHERE order_id = '$order_id'";
    $result = mysqli_query($conn,$sql);

    if($result){
        $_SESSION['updatepending'] = 'อัพเดทสถานะการจัดส่งเรียบร้อยเเล้ว';
        header("Location:adminindex.php");
    }else{
        $_SESSION['updatepending'] = 'เกิดข้อผิดพลาดของการอัพเดทสถานะการจัดส่งอาหาร';
        header("Location:adminindex.php");
    }
?>