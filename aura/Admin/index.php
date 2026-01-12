<?php
    
    //database connection
    require('../config/db.php');

    
    
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Page</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    
<!--Form method post-->
<form action="login.php" method="POST">
    <h1>Admin Login</h1>

    


    <label>Username</label>
    <input type="text" name="username" placeholder="Enter username" autocomplete="off" required></input>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" autocomplete="off" required></input>

    <button type="submit" name="submit">Login</button>




</form>


    

    

</body>

</html>