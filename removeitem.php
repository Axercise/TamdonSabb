<?php

    include('dbconnect.php');
    session_start();

    if(isset($_GET['menu_id'])){
        $menu_id = $_GET['menu_id'];

        if (isset($_SESSION['cart'])) {
            
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['menu_id'] == $menu_id) {

                    unset($_SESSION['cart'][$key]);
                    $_SESSION['remove'] = "ลบเมนูสำเร็จ";
                    
                }
            }
    
        }
    }
    
    header("Location: cart.php");
    exit();
    
    
    
?>