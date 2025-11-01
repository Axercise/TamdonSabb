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
                <li><a href="cart.php">ย้อนกลับ</a></li>
                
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

   <br>


    

    
     <!-- ฟอร์มเพิ่มที่อยู่ใหม่ -->
     <form action="updateaddress.php" class="createmenu" method="post">
        <h3>เพิ่มที่อยู่ใหม่</h3>
        <label for="address">ที่อยู่</label>
        <textarea name="address" required></textarea>
        
        <label for="city">จังหวัด</label>
        <input type="text" name="city" required>

        <label for="postal_code">รหัสไปรษณีย์</label>
        <input type="number" name="postal_code" required>

        <label for="phone_number">เบอร์โทรศัพท์</label>
        <input type="number" name="phone_number" required>

        <div class="newmenusubmit">              
            <button type="submit" name="addaddress">เพิ่มที่อยู่</button>
        </div>
    </form>

    <!-- แสดงที่อยู่เก่า -->
    <?php 
        $user_id = $_GET['user_id'];
        $sql = "SELECT * FROM shipping_address WHERE user_id = '$user_id'";
        $result = mysqli_query($conn, $sql);
    ?>

    <?php while($addr = mysqli_fetch_assoc($result)): ?>

    <form action="deleteaddress.php" class="createmenu" method="POST">
        <h3>ที่อยู่เก่า</h3> 

        <input type="hidden" name="user_id" value="<?php echo $addr['user_id'] ?>">

        <label for="address">ที่อยู่</label>
        <textarea name="address" disabled><?php echo $addr['address'] ?></textarea>
        
        <label for="city">จังหวัด</label>
        <input type="text" name="city" value="<?php echo $addr['city'] ?>" readonly>

        <label for="postal_code">รหัสไปรษณีย์</label>
        <input type="number" name="postal_code" value="<?php echo $addr['postal_code'] ?>" readonly>
        
        <label for="phone_number">เบอร์โทรศัพท์</label>
        <input type="number" name="phone_number" value="<?php echo $addr['phone_number'] ?>" readonly>

        <div class="newmenusubmit">              
            <button type="submit" name="deleteaddress">ลบที่อยู่</button>
        </div>
    </form>

    <?php endwhile; ?>
    
</body>


<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .createmenu {
            width: 50%;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        h3 {
            text-align: center;
            color: #2c3e50;
        }

        label {
            font-size: 14px;
            color: #34495e;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="number"], textarea {
            width: 98%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #2c3e50;
        }

        textarea {
            resize: vertical;
        }

        .newmenusubmit {
            text-align: center;
        }

        .newmenusubmit button {
            background-color: #3498db;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .newmenusubmit button:hover {
            background-color: #2980b9;
        }

        form .createmenu[disabled] textarea, form .createmenu[disabled] input {
            background-color: #ecf0f1;
        }

        form h3 {
            font-size: 18px;
            font-weight: bold;
        }
    </style>