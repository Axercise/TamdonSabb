<?php

    include('dbconnect.php');
    session_start();

    if(isset($_POST['checkout'])){
        
       $user_id = $_SESSION['user_id'];
       $order_date = $_POST['order_date'];
       $total_price = $_POST['total_price'];
       
        
       $sql = "INSERT INTO orders (user_id,order_date,total_price) VALUES ('$user_id','$order_date','$total_price')";
       $result = mysqli_query($conn,$sql);
    
       // insert_id เพิ่มค่าที่เป็นค่า AutoIncreament ของอันเก่า 
       $order_id = mysqli_insert_id($conn);

        if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item){
           
        $menu_id = $item['menu_id'];
        $menu_name = $item['menu_name'];
        $price = $item['price'];
        
        $order_query = "INSERT INTO order_details (order_id,menu_id,menu_name,price) VALUES ('$order_id','$menu_id','$menu_name','$price')";
        $result_order = mysqli_query($conn,$order_query);
        
        if($result_order){
            $_SESSION['checksuccess'] = "สั่งอาหารเรียบร้อยเเล้ว";
            unset($_SESSION['cart']);
            header("Location:cart.php");
        }else{
            $_SESSION['checksuccess'] = 'สั่งอาหารไม่สำเร็จ เกิดข้อผิดพลาด';
            header("Location:cart.php");
        }

    }

        }else{
            $_SESSION['checksuccess'] = 'กรุณาเลือกเมนูอาหารลงตะกร้าก่อนที่จะสั่งอาหาร';
            header("Location:cart.php");
        }


    }
    elseif(empty($_POST['checkout'])){
        $_SESSION['checksuccess'] = 'กรุณาเลือกเมนูอาหารก่อนที่จะสั่งอาหาร';
            header("Location:cart.php");
    }

?>