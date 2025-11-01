<?php

    include('dbconnect.php');
    session_start();

    $menu_id = $_GET['menu_id'];

    $sql = "DELETE FROM menu WHERE menu_id = $menu_id"; 
    $result = mysqli_query($conn,$sql);

    if($result){
        $_SESSION['delete'] = "ลบเมนูสำเร็จ";
        header("Location:adminshowmenu.php");
    }else{
        $_SESSION['delete'] = "ลบข้อมูลไม่สำเร็จ";
        header("Location:adminshowmenu.php");
    }

?>