<?php

    include('dbconnect.php');
    session_start();

    if(!isset($_SESSION['username'])){
        $_SESSION['error'] = "You must Sign in first .";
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
                <li><a href="history.php">ย้อนกลับ</a></li>
                
            
                
                <?php if(isset($_SESSION['username'])):?>
                <li>Hi <?php echo $_SESSION['user_type']?> <?php echo $_SESSION['username']?></li>
                   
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
        $sql = "SELECT * FROM order_details WHERE order_id = '$order_id'";
        $result = mysqli_query($conn,$sql);
        $count = 1;
        $total_price = 0
    
    ?>

    
    <h2>รายละเอียดการสั่งซื้อ</h2>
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

        
        <tr class="total-row">
            <td colspan="3">รวม</td>
            <td><?php echo $total_price; ?> THB</td>
        </tr>
    </table>          

    

</body>    

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .moreinfo {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
        }

        .moreinfo th, .moreinfo td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        .moreinfo th {
            background-color: #3498db;
            color: white;
            font-weight: normal;
            text-align: center;
        }

        .moreinfo tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .moreinfo td {
            text-align: center;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .total-row {
            font-weight: bold;
            background-color: #ecf0f1;
        }

    </style>