<?php

    include('dbconnect.php');
    session_start();

    $order_id = $_GET['order_id'];


    $sql = "DELETE FROM order_details WHERE order_id = '$order_id'";
    $result = mysqli_query($conn,$sql);

    $sql2 = "DELETE FROM orders WHERE order_id = '$order_id'";
    $result2 = mysqli_query($conn,$sql2);


    if($result2){
        $_SESSION['thankyou'] = 'ขอบคุณที่อุดหนุนร้าน TamdonSabb นะคะ ';
        header("Location:history.php");
    }else{
        $_SESSION['thankyou'] = 'เกิดข้อผิดพลาด ';
        header("Location:history.php");
    }

?>