<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamdonSabb</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <header>

        <div class="logo">
            <a href="index.php">TamdonSabb</a>
        </div>
        
        <nav>
            <ul>
                <li>SIGN UP</li>
                <!-- <li><a href="cart.php">ตะกร้า</a></li>
                <li><a href="history.php">ประวัติการสั่งซื้อ</a></li>
                <li><a href="logre.php">เข้าสู่ระบบ</a></li> -->
            </ul>
        </nav>

    </header>
    
    <div class="container">
        <div class="register-form">

            <h2>Sign Up</h2>
            <?php if(isset($_SESSION['annouced'])){
                    echo $_SESSION['annouced'];
                    unset($_SESSION['annouced']);
            }

            ?>
            <form action="registerprocess.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="email" name="email" placeholder="Emali" required>
                <button type="submit">Register</button>
            </form>

        </div>
            
        <div class="already">

            <p>Already have account ?</p><a href="login.php">Sign In</a>

        </div>
    </div>
    
</body>
</html>

<style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            flex-direction: column;
        }

        .register-form {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .register-form h2 {
            color: #3498db;
            margin-bottom: 20px;
        }

        .register-form form input {
            width: 93%;
            padding: 12px;
            margin: 10px 0;
            border: 2px solid #ddd;
            border-radius: 5px;
        }

        .register-form form input:focus {
            border-color: #3498db;
            outline: none;
        }

        .register-form button {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .register-form button:hover {
            background-color: #2980b9;
        }

        .already {
            text-align: center;
            margin-top: 20px;
        }

        .already p {
            display: inline-block;
            margin-right: 10px;
            font-size: 16px;
        }

        .already a {
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
            padding: 10px 15px;
            border: 2px solid #3498db;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .already a:hover {
            background-color: #3498db;
            color: #fff;
        }

        .message {
            color: #e74c3c;
            margin-bottom: 10px;
        }

    </style>