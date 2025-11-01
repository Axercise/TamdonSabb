<?php

    include('dbconnect.php');
    session_start();

    if(!isset($_SESSION['username'])){
        $_SESSION['error'] = "You must Sign in first .";
        header("Location:reportloginfirst.php");
    }

    if(isset($_GET['logout'])){
        session_destroy();
        unset($_SESSION['username']);
        header("Location:login.php");
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamdonSabb</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>

        <div class="logo">
            <a href="adminindex.php">TamdonSabb</a>
        </div>
        
        <nav>
            <ul>
                <li><a href="adminindex.php">ย้อนกลับ</a></li>
                
                <?php if(isset($_SESSION['username'])):?>
                <li>Hi <?php echo $_SESSION['username']?></li>
                   
                <?php else:?>
                <li><a href="register.php">เข้าสู่ระบบ</a></li>
                <?php endif;?>

                <?php if(isset($_SESSION['username'])):?>
                <li><a href="index.php?logout='1'">Logout</a></li>
                <?php endif;?>
            </ul>
        </nav>

    </header>

    <?php 

        $order_id = $_GET['order_id'];
        $user_id = $_GET['user_id'];

        $sql = "SELECT * FROM order_details WHERE order_id = '$order_id'";
        $result = mysqli_query($conn,$sql);

        $address = "SELECT * FROM shipping_address WHERE user_id = '$user_id'";
        $addressresult = mysqli_query($conn,$address);
        
        $count = 1;
        $total_price = 0
    
    ?>
<br>
<table class="moreinfo">
        <tr>
            <th>ลำดับ</th>
            <th>รหัสเมนู</th>
            <th>ชื่อเมนู</th>
            <th>ราคา (THB)</th>
        </tr>

        <?php while($info = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $count++; ?></td>
            <td><?php echo $info['menu_id']; ?></td>
            <td><?php echo $info['menu_name']; ?></td>
            <td><?php echo $info['price']; ?> THB</td>
        </tr>
        <?php $total_price += $info['price']; ?>
        <?php endwhile; ?>

        <tr>
            <td colspan="3">รวม</td>
            <td><?php echo $total_price; ?> THB</td>
        </tr>
    </table>

    
    <?php while($addr = mysqli_fetch_assoc($addressresult)): ?>
    <div class="order-address">
        <h3>ที่อยู่ผู้สั่งอาหาร</h3>
        <p><span>ที่อยู่:</span> <?php echo $addr['address']; ?></p>
        <p><span>จังหวัด:</span> <?php echo $addr['city']; ?></p>
        <p><span>รหัสไปรษณีย์:</span> <?php echo $addr['postal_code']; ?></p>
        <p><span>เบอร์โทรศัพท์:</span> <?php echo $addr['phone_number']; ?></p>
    </div>
    <?php endwhile; ?>

    
</body>   

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .moreinfo {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .moreinfo th, .moreinfo td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        .moreinfo th {
            background-color: #3498db;
            color: white;
            font-weight: normal;
        }

        .moreinfo tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .moreinfo tr:last-child {
            background-color: #eaf2f8;
            font-weight: bold;
        }

        .order-address {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            line-height: 1.6;
        }

        .order-address h3 {
            margin: 0 0 15px;
            font-size: 20px;
            color: #3498db;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }

        .order-address p {
            margin: 10px 0;
            font-size: 16px;
        }

        .order-address p span {
            font-weight: bold;
            color: #555;
        }
    </style>
