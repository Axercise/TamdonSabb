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
                <li><a href="adminindex.php">รายการคำสั่งซื้อ</a></li>
                <li><a href="adminmenu.php">เพิ่มเมนู</a></li>
                <li><a href="adminshowmenu.php">เมนู</a></li>
                
                <?php if(isset($_SESSION['username'])):?>
                <li>Hi <?php echo $_SESSION['user_type']?> <?php echo $_SESSION['username']?></li>
                   
                <?php else:?>
                <li><a href="register.php">เข้าสู่ระบบ</a></li>
                <?php endif;?>

                <?php if(isset($_SESSION['username'])):?>
                <li><a href="index.php?logout='1'">Logout</a></li>
                <?php endif;?>

                <li>
                    <?php if(isset($_SESSION['annouced'])){
                echo $_SESSION['annouced'];
                unset($_SESSION['annouced']);
        }

        ?>
        </li>
                
            </ul>
        </nav>

    </header>

        <?php
        
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($conn,$sql);

        ?>
<br>
    <div class="status-message">
        <?php
            if (isset($_SESSION['updatepending'])) {
                echo $_SESSION['updatepending'];
                unset($_SESSION['updatepending']);
            }
        ?>
    </div>

    
    <table class="pending">
        <tr>
            <th>หมายเลขคำสั่งซื้อ</th>
            <th>เวลาที่สั่ง</th>
            <th>ราคา (THB)</th>
            <th>สถานะ</th>
            <th>อัพเดตสถานะ</th>
            <th>รายละเอียดการสั่งซื้อ</th>
        </tr>

        <?php while ($order = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $order['order_id']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td><?php echo $order['total_price']; ?> THB</td>
            <td><?php echo $order['order_status']; ?></td>
            <td>
                <form action="adminstatus.php" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                    <select name="order_status">
                        <option value="Pending" <?php if ($order['order_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Processing" <?php if ($order['order_status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                        <option value="Completed" <?php if ($order['order_status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if ($order['order_status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                    <button type="submit">อัพเดต</button>
                </form>
            </td>
            <td><a href="adminmoreinfo.php?order_id=<?php echo $order['order_id']; ?>&user_id=<?php echo $order['user_id']; ?>">ดูรายละเอียด</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    
</body>
</html>

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .pending {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
        }

        .pending th, .pending td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        .pending th {
            background-color: #3498db;
            color: white;
            font-weight: normal;
        }

        .pending tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .pending td form {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pending select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .pending button {
            background-color: #2ecc71;
            border: none;
            padding: 7px 12px;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .pending button:hover {
            background-color: #27ae60;
        }

        .pending a {
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }

        .pending a:hover {
            color: #2980b9;
        }

        .status-message {
            text-align: center;
            color: #27ae60;
            margin-bottom: 15px;
            font-size: 16px;
        }
    </style>