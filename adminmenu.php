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
                <!-- <li><a href="cart.php"></a></li>
                <li><a href="history.php">ประวัติการสั่งซื้อ</a></li> -->
                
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
    
    <div class="message">
        <?php if(isset($_SESSION['message'])): ?>
            <?php echo $_SESSION['message']; ?>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
    </div>

    <form action="admincreatemenu.php" class="createmenu" method="post" enctype="multipart/form-data">
        <label for="">ชื่อเมนู</label>
        <input type="text" name="menu_name" required>

        <div class="description">
            <label for="">คำอธิบาย</label>
            <textarea name="description" required></textarea>
        </div>

        <label for="">ราคา</label>
        <input type="text" name="price" required>

        <label for="">ประเภท</label>
        <input type="radio" name="categories" value="1" required>เนื้อไก่
        <input type="radio" name="categories" value="2">เนื้อหมู
        <input type="radio" name="categories" value="3">เนื้อวัว

        <label for="formFile">รูปภาพ</label>
        <input type="file" name="image" accept="image/png, image/jpg, image/jpeg" required>

        <div class="newmenusubmit">
            <input type="submit" value="เพิ่มเมนูอาหารใหม่">
        </div>
    </form>
    
</body>
</html>

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            
        }

        .message {
            max-width: 600px;
            margin: 10px auto;
            padding: 15px;
           
            color: green;
            border-radius: 5px;
            text-align: center;
            font-size: 16px;
        }

        .createmenu {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .createmenu label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .createmenu input[type="text"], 
        .createmenu textarea {
            width: 96%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .description textarea {
            resize: vertical;
            height: 100px;
        }

        .createmenu input[type="radio"] {
            margin-right: 10px;
        }

        .createmenu input[type="file"] {
            margin-bottom: 15px;
            font-size: 14px;
        }

        .newmenusubmit {
            text-align: center;
        }

        .newmenusubmit input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #3498db;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .newmenusubmit input[type="submit"]:hover {
            background-color: #2980b9;
        }

    </style>