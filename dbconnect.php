<?php

    // เชื่อมฐานข้อมูล

    $conn = mysqli_connect("localhost","root","","food_order_management");

    if($conn){
        // echo "เชื่อมต่อ";
    }else{
        echo "something went wrong";
    }

?>