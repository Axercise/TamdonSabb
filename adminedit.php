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
                <li><a href="adminshowmenu.php">ย้อนกลับ</a></li>
                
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
    <?php 

        $menu_id = $_GET['menu_id'];
        $sql = "SELECT * FROM menu WHERE menu_id = '$menu_id'";
        $result = mysqli_query($conn,$sql);

        $row = mysqli_fetch_assoc($result);

    ?>


<form action="adminupdatemenu.php" class="createmenu" method="post" enctype="multipart/form-data">
        <input type="hidden" value="<?php echo $row['menu_id']; ?>" name="menu_id">
        
        <label for="">ชื่อเมนู</label>
        <input type="text" name="menu_name" value="<?php echo $row['menu_name']; ?>">

        <div class="description">
            <label for="">คำอธิบาย</label>
            <textarea name="description"><?php echo $row['description']; ?></textarea>
        </div>

        <label for="">ราคา</label>
        <input type="text" name="price" value="<?php echo $row['price']; ?>">

        <label for="">ประเภท</label>
        <?php if($row['category_id'] == '1'): ?>
            <input type="radio" name="categories" value="1" checked>เนื้อไก่
            <input type="radio" name="categories" value="2">เนื้อหมู
            <input type="radio" name="categories" value="3">เนื้อวัว
        <?php elseif($row['category_id'] == '2'): ?>
            <input type="radio" name="categories" value="1">เนื้อไก่
            <input type="radio" name="categories" value="2" checked>เนื้อหมู
            <input type="radio" name="categories" value="3">เนื้อวัว
        <?php else: ?>
            <input type="radio" name="categories" value="1">เนื้อไก่
            <input type="radio" name="categories" value="2">เนื้อหมู
            <input type="radio" name="categories" value="3" checked>เนื้อวัว
        <?php endif; ?>
        
        <label for="formFile">รูปภาพ</label>
        <input type="file" name="image" accept="image/png, image/jpg, image/jpeg">

        <div class="newmenusubmit">           
            <input type="submit" value="แก้ไขข้อมูลเมนูอาหาร">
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
            max-width: 800px;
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
            font-weight: bold;
            color: #333;
        }

        .createmenu input[type="text"], 
        .createmenu textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .createmenu textarea {
            height: 80px;
            resize: vertical;
        }

        .createmenu input[type="radio"] {
            margin-right: 5px;
        }

        .createmenu input[type="file"] {
            margin-top: 5px;
            margin-bottom: 15px;
        }

        .createmenu .newmenusubmit {
            text-align: center;
        }

        .createmenu input[type="submit"] {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .createmenu input[type="submit"]:hover {
            background-color: #2980b9;
        }
    </style>