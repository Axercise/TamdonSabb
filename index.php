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
            <a href="index.php">TamdonSabb</a>
        </div>
        
        <nav>
            <ul>

                
                <li><a href="menu.php">เมนู</a></li>
                <li><a href="cart.php">ตะกร้า</a></li>
                <li><a href="history.php">ประวัติการสั่งซื้อ</a></li>
                
                <?php if(isset($_SESSION['username'])):?>
                <li>Hi <?php echo $_SESSION['username']?></li>
                   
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
                        }?>
                </li>
            </ul>
        </nav>

    </header>

    <div class="food-container">
        
        <div class="food-card">
            <img src="image/23617d3d-da15-478b-a837-aa45b407be35.jpg" alt="ชื่อเมนู">
            <div class="food-info">
                <h3>หมูผัดผงกระหรี่</h3>
                <p>ผงกระหรี่นัวๆส่งตรงจากกระหรี่</p>
                <p class="price">฿119</p>
                <button><a href="menu.php" style="text-decoration:none;">สั่งซื้อ</a></button>
            </div> 
        </div>

        <div class="food-card">
            <img src="image/ddc49bfb-3258-46b1-af1a-accb2ba2217b.jpg" alt="ชื่อเมนู">
            <div class="food-info">
                <h3>ไก่ย่าง</h3>
                <p>ไก่ย่างเนื้อเเน่นๆตัวโตๆ</p>
                <p class="price">฿60</p>
                <button><a href="menu.php" style="text-decoration:none;">สั่งซื้อ</a></button>
            </div> 
        </div>

        
        
    </div>
    
    <div class="food-container">
        <div class="food-card">
            <img src="image/RackMultipart20191122-32654-1vvpyr6.jpg" alt="ชื่อเมนู">
            <div class="food-info">
                <h3>เสต็ก</h3>
                <p>เนื้อวัวตัวเเน่นๆเนื้อนุ่มละลายในปาก</p>
                <p class="price">฿230</p>
                <button><a href="menu.php" style="text-decoration:none;">สั่งซื้อ</a></button>
            </div> 
        </div>
        
        <div class="food-card">
            <img src="image/หมู.png" alt="ชื่อเมนู">
            <div class="food-info">
                <h3>หมูย่าง</h3>
                <p>หมูย่างเนื้อนุ่มเด้งหนึบหนับกรุบกริบ</p>
                <p class="price">฿180</p>
                <button><a href="menu.php" style="text-decoration:none;">สั่งซื้อ</a></button>
            </div> 
        </div>
    </div>
    
</body>
</html>


<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
        }
        .food-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .food-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .food-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .food-info {
            padding: 15px;
            text-align: center;
        }

        .food-info h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .food-info p {
            margin: 10px 0;
            font-size: 16px;
            color: #666;
        }

        .food-info .price {
            font-weight: bold;
            color: #e74c3c;
        }

        .food-info button {
            margin-top: 10px;
            padding: 8px 16px;
            border: none;
            background-color: #2ecc71;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .food-info button:hover {
            background-color: #27ae60;
        }
</style>