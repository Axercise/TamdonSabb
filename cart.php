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

    if(isset($_SESSION['cart'])){
        $cart = $_SESSION['cart'];
    }else{
        $cart = [];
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
    <main>
        <!-- แสดงผลการแจ้งเตือน -->
        <div>
            <?php if(isset($_SESSION['deleteaddress'])): ?>
                <div class="notification">
                    <?php echo $_SESSION['deleteaddress']; ?>
                    <?php unset($_SESSION['deleteaddress']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['address'])): ?>
                <div class="notification">
                    <?php echo $_SESSION['address']; ?>
                    <?php unset($_SESSION['address']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['checksuccess'])): ?>
                <div class="notification">
                    <?php echo $_SESSION['checksuccess']; ?>
                    <?php unset($_SESSION['checksuccess']); ?>
                </div>
            <?php endif; ?>

            <?php if(isset($_SESSION['remove'])): ?>
                <div class="notification">
                    <?php echo $_SESSION['remove']; ?>
                    <?php unset($_SESSION['remove']); ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- แสดงผลตะกร้าสินค้า -->
        <?php 
            $count = 1;
            $total_price = 0;
        ?>

        <?php if (count($cart) > 0): ?>
            <table class="cart">
                <tr>
                    <th>ลำดับ</th>
                    <th>ชื่อเมนู</th>
                    <th>ราคา</th>
                    <th>ลบรายการเมนู</th>
                </tr>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo $item['menu_name']; ?></td>
                        <td><?php echo $item['price']; ?> THB</td>
                        <td><a href="removeitem.php?menu_id=<?php echo $item['menu_id']; ?>">ลบเมนู</a></td>
                    </tr>
                    <?php $total_price += $item['price']; ?>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3">รวม</td>
                    <td><?php echo $total_price; ?> THB</td>
                </tr>
            </table>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>

        <div class="cart-total">
            <p>รวมทั้งหมด: <?php echo $total_price; ?> THB</p>
        </div>

        <!-- ปุ่มการทำงาน -->
        <div class="button-container">
            <?php 
                $user_id = $_SESSION['user_id'];
                $sql = "SELECT * FROM users WHERE user_id ='$user_id'";
                $result = mysqli_query($conn,$sql);
                $user_id = mysqli_fetch_assoc($result);
            ?>
            <button><a href="addressform.php?user_id=<?php echo $user_id['user_id']; ?>">กรอกข้อมูลที่อยู่</a></button>
            
            <form action="checkout.php" method="POST">
                <input type="hidden" name="order_date" id="order_date">
                <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                <button type="submit" name="checkout">ยืนยันการสั่งซื้อ</button>
            </form>
        </div>
    </main>

    <script>
        // ตั้งค่าเวลาในฟิลด์ hidden เป็นเวลาปัจจุบันของเซิร์ฟเวอร์
        document.getElementById('order_date').value = new Date().toISOString().slice(0, 19).replace('T', ' ');
    </script>   


    
</body>
</html>

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        main {
            width: 80%;
            margin: 0 auto;
            padding: 20px 0;
        }

        .notification {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            color: #27ae60;
        }

        .cart {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .cart th, .cart td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .cart th {
            background-color: #3498db;
            color: #fff;
        }

        .cart td {
            font-size: 16px;
        }

        .cart tr:hover {
            background-color: #f1f1f1;
        }

        .cart a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: color 0.3s ease;
            border: 2px solid black;
            background-color: red;
            padding:6px;
            border-radius: 10px;
        }

        .cart a:hover {
            color: #c0392b;
        }

        .cart-total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 20px;
        }

        .button-container {
            text-align: center;
            margin-top: 20px;
        }

        .button-container button, .button-container a {
            background-color: #3498db;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            text-decoration: none;
            margin-top: 20px;
        }

        .button-container button:hover, .button-container a:hover {
            background-color: #2980b9;
        }

        .button-container a {
            display: inline-block;
            margin-top: 10px;
        }

    </style>