<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

<!--Box icon css link-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<!--External css link-->
    <link rel="stylesheet" href="adminnavbar.css">
</head>
<body>
    <!-- Box icon navbar-->
    <nav class="navbar">
        <div class="logo">
            <h2>Admin Panel</h2>
        </div>
        <ul class="nav-menu">
            <li><a href="dashboard.php"><i class='bx bxs-dashboard'></i> Dashboard</a></li>
            
            <li><a href="adminmen.php"><i class='bx bxs-user'></i> Products</a></li>
            <li><a href="adminusers.php"><i class='bx bxs-user'></i> Users</a></li>
            <li><a href="adminemps.php"><i class='bx bxs-user'></i> Employees</a></li>
            
        </ul>
        <div class="logout" name="logout">
            <a href="logout.php"><i class='bx bxs-log-out'></i> Logout</a>
        </div>
    </nav>
</body>
</html>