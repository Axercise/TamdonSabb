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

    <main>
        
            <div>
                <?php if(isset($_SESSION['addcartnotification'])):?>
                <div class="notification">
                    <?php echo $_SESSION['addcartnotification']?>
                    <?php unset($_SESSION['addcartnotification'])?>
                </div>        
                <?php endif;?>
            </div>

        <div class="menu-container">

            <!-- โชว์เมนูงับ -->

            

            <?php 
            $sql = "SELECT * FROM menu";
            $result = mysqli_query($conn,$sql);
            
            while($row = mysqli_fetch_assoc($result)){?>

            

            <div class="menu-item">
                <form action="addmenu.php" method="post">

                    <input type="hidden" value="<?php echo $row['menu_id']?>" name="menu_id">
                    <input type="hidden" value="<?php echo $row['menu_name']?>" name="menu_name">
                    <input type="hidden" value="<?php echo $row['description']?>" name="description">
                    <input type="hidden" value="<?php echo $row['price']?>" name="price">

                    

                    <img src="image/<?php echo $row['image']?>" width="120" alt="">
                    <h3><?php echo $row['menu_name']?></h3>
                    <p><?php echo $row['description']?></p>
                    <p class="price"><?php echo $row['price']?> THB</p>

                    <button type="submit" class="order-button" name="addtocart">เพิ่มลงตะกร้า</button>

                </form>
            </div>
            
            <?php } ?>
            
        </div>
    </main>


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

        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .menu-item {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            margin: 20px;
            text-align: center;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .menu-item:hover {
            transform: translateY(-10px);
        }

        .menu-item img {
            border-radius: 10px;
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
        }

        .menu-item h3 {
            color: #3498db;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .menu-item p {
            font-size: 16px;
            color: #555;
            margin-bottom: 10px;
        }

        .price {
            font-size: 18px;
            color: #e74c3c;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .order-button {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .order-button:hover {
            background-color: #2980b9;
        }

        .notification {
            text-align: center;
            margin-bottom: 20px;
            font-size: 18px;
            color: #27ae60;
        }

    </style>