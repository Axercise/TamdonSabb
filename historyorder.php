<?php

    include('dbconnect.php');
    session_start();

    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM orders WHERE user_id = '$user_id'";
    $result = mysqli_query($conn,$sql);
?>

    

        

    
    

    

