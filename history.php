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
            <a href="index.php">TamdonSabb</a>
        </div>
        
        <nav>
            <ul>
                <li><a href="index.php">ย้อนกลับ</a></li>
                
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

        $user_id = $_SESSION['user_id'];
        // ดึงรายละเอียดเมนู
        $sql = "SELECT * FROM orders WHERE user_id = '$user_id'";


        $result = mysqli_query($conn,$sql);

    ?>
<br>
<div class="message">
        <?php if (isset($_SESSION['thankyou'])): ?>
            <?php echo $_SESSION['thankyou']; ?>
            <?php unset($_SESSION['thankyou']); ?>
        <?php endif; ?>
    </div>

    <!-- ประวัติการสั่งซื้อ -->
    <table class="history">
        <tr>
            <th>หมายเลขคำสั่งซื้อ</th>
            <th>วันที่และเวลา</th>
            <th>ราคา</th>
            <th>สถานะ</th>
            <th>รายละเอียดการสั่งซื้อ</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $order['order_id']; ?></td>
                <td><?php echo $order['order_date']; ?></td>
                <td><?php echo $order['total_price']; ?> THB</td>
                <td><?php echo $order['order_status']; ?></td>
                <td>
                    <?php if ($order['order_status'] == 'Completed'): ?>
                        <button><a href="gotorder.php?order_id=<?php echo $order['order_id']; ?>">ได้รับอาหารแล้ว</a></button>
                    <?php else: ?>
                        <a href="moreinfo.php?order_id=<?php echo $order['order_id']; ?>">ดูรายละเอียด</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="empty">ไม่มีคำสั่งซื้อในประวัติ</td>
            </tr>
        <?php endif; ?>           
    </table>

    
    
</body>
</html>

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .history {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
        }

        .history th, .history td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        .history th {
            background-color: #3498db;
            color: white;
            font-weight: normal;
            text-align: center;
        }

        .history tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .history td a {
            color: #3498db;
            text-decoration: none;
            padding: 8px 12px;
            border: 1px solid #3498db;
            border-radius: 4px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .history td a:hover {
            background-color: #3498db;
            color: #fff;
        }

        .history button {
            background-color: #2ecc71;
            border: none;
            padding: 8px 0px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .history button:hover {
            background-color: #27ae60;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .message {
            text-align: center;
            font-size: 16px;
            color: #27ae60;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            color: #e74c3c;
            font-size: 18px;
        }
    </style>