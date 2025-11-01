<?php

    include('dbconnect.php');
    session_start();

    $menu_id = $_POST['menu_id'];
    $menu_name = $_POST['menu_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['categories'];

    $sql = "UPDATE menu SET menu_name = '$menu_name' ,
            description = '$description' , price = '$price' , category_id = '$category_id' 
            WHERE menu_id = '$menu_id' ";

    $result = mysqli_query($conn,$sql);

    if($result){        
        $_SESSION['updatesuccess'] = "เเก้ไขข้อมูลเมนูเรียบร้อยเเล้ว";
        header('Location:adminshowmenu.php');
    }else{
        $_SESSION['updatesuccess'] = "เเก้ไขข้อมูลไม่สำเร็จ";
        header('Location:adminshowmenu.php');
    }

    // อย่าลืมระบบ Update รูปภาพ มาเเก้ด้วยเด้อ
?>