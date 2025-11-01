<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamdonSabb</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <header>

        <div class="logo">
            <a href="index.php">TamdonSabb</a>
        </div>
        
        <nav>
            <ul>
                <li></li>
                
            </ul>
        </nav>

    </header>
    
    <div class="container">
        <div class="warning">
                <h3>Please Sign In before using the customer service</h3>
            </div>

        <div class="already">

            <p>Don't Have an account ?</p><a href="register.php">Sign Up</a>
            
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
        }

        .warning {
            background-color: #ffcccc;
            border: 1px solid #ff4d4d;
            padding: 20px;
            margin: 30px auto;
            width: 60%;
            text-align: center;
            border-radius: 8px;
            color: #cc0000;
            font-size: 18px;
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

        /* Container for centering content */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 60vh;
        }
</style>