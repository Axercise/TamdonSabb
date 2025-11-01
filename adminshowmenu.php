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

    <?php
    
        $check_menu = "SELECT * FROM menu";
        $result = mysqli_query($conn,$check_menu);
        $row = mysqli_num_rows($result);
        $count = 1;
    
    ?>

<div class="message">
        <?php if(isset($_SESSION['updatesuccess'])): ?>
            <?php echo $_SESSION['updatesuccess']; ?>
            <?php unset($_SESSION['updatesuccess']); ?>
        <?php endif; ?>

        <?php if(isset($_SESSION['delete'])): ?>
            <?php echo $_SESSION['delete']; ?>
            <?php unset($_SESSION['delete']); ?>
        <?php endif; ?>
    </div>

    <table class="showmenu">
        <tr>
            <th>ลำดับ</th>
            <th>รูปภาพ</th>
            <th>ชื่อเมนู</th>
            <th>คำอธิบาย</th>
            <th>ราคา</th>
            <th>แก้ไขเมนู</th>
            <th>ลบเมนู</th>
        </tr>

        <?php if($row > 0): ?>
            <?php while($menu = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td>
                        <img src="image/<?php echo $menu['image']; ?>" width="100" height="100"> 
                    </td>
                    <td><?php echo $menu['menu_name']; ?></td>
                    <td><?php echo $menu['description']; ?></td>
                    <td><?php echo $menu['price']; ?> THB</td>
                    <td><a href="adminedit.php?menu_id=<?php echo $menu['menu_id']; ?>">แก้ไข</a></td>
                    <td><a href="admindelete.php?menu_id=<?php echo $menu['menu_id']; ?>">ลบเมนู</a></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="empty-row">ไม่มีเมนู</td>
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

        .message {
            max-width: 800px;
            margin: 10px auto;
            padding: 15px;
            color: green;
            border-radius: 5px;
            text-align: center;
            font-size: 16px;
        }

        .showmenu {
            width: 100%;
            max-width: 1000px;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .showmenu th, .showmenu td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            font-size: 14px;
        }

        .showmenu th {
            background-color: #3498db;
            color: white;
        }

        .showmenu td img {
            border-radius: 4px;
            object-fit: cover;
        }

        .showmenu tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .showmenu tr:hover {
            background-color: #e0e0e0;
        }

        .showmenu a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        .showmenu a:hover {
            color: #2980b9;
        }

        .empty-row {
            text-align: center;
            font-size: 16px;
            color: #888;
            padding: 20px;
        }

    </style>
