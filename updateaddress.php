<?php

    include('dbconnect.php');
    session_start();

    $user_id = $_SESSION['user_id'];

    if(isset($_POST['addaddress'])){

        $sql = "SELECT * FROM shipping_address WHERE user_id = '$user_id'";
        $check_num_row = mysqli_query($conn,$sql);
        if(mysqli_num_rows($check_num_row) > 0){

            $_SESSION['address'] = "มีที่อยู่ก่อนหน้านี้อยู่เเล้ว";
            header("Location:cart.php");

        }else{

            $address = $_POST['address'];
            $city = $_POST['city'];
            $postal_code = $_POST['postal_code'];
            $phone_number = $_POST['phone_number'];

            $query = "INSERT INTO shipping_address (user_id,address,city,postal_code,phone_number) VALUES ('$user_id','$address','$city','$postal_code','$phone_number')";
            $result = mysqli_query($conn,$query);

            if($result){
                $_SESSION['address'] = "เพิ่มที่อยู่สำเร็จ";
                header("Location:cart.php");
            }else{
                $_SESSION['address'] = "เพิ่มที่อยู่ไม่สำเร็จ";
                header("Location:cart.php");

        }
        
    }


    }

?>