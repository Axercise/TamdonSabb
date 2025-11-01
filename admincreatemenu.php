<?php

    include("dbconnect.php");
    session_start();

    $menu_name = $_POST['menu_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['categories'];
    $image_name = $_FILES['image']['name'];


    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = 'image/';
    $image_location = $folder . $image_name;

    $sql = "INSERT INTO menu (menu_name,description,price,category_id,image) 
            VALUES ('$menu_name','$description','$price','$category','$image_name')";
    $query = mysqli_query($conn,$sql);

    if($query){
        move_uploaded_file($image_tmp,$image_location);

        $_SESSION['message'] = 'เพิ่มเมนูสำเร็จ';
        header('Location:adminmenu.php');
    }else{
        $_SESSION['message'] = 'เพิ่มข้อมูลไม่สำเร็จ';
        header('Location:adminmenu.php');
    }


?>