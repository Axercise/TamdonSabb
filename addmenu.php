<?php

    include('dbconnect.php');
    session_start();

    if(isset($_POST['addtocart'])){
        $menu_id = $_POST['menu_id'];
        $menu_name = $_POST['menu_name'];
        $price = $_POST['price'];

        $_SESSION['cart'][] = [
            'menu_id' => $menu_id,
            'menu_name' => $menu_name,
            'price' => $price
        ];
        $_SESSION['addcartnotification'] = "เพิ่มลงตะกร้าเรียบร้อยเเล้ว";
        header("Location:menu.php");
    }

?>