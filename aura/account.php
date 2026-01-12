

<?php
  session_start();
  include("config/db.php");

  if(!isset($_SESSION['Uname']))
  {
    header("Location: Lform.php");
    exit();
  }

  $currentuser= $_SESSION['Uname'];

  $sql= "select * from customers where user_name='$currentuser'";

  $result= mysqli_query($con, $sql);
  

  
  
   $row=mysqli_fetch_assoc($result);
    
        $id= $row['customer_id'];
        $fname= $row['FirstName'];
        $lname= $row['LastName'];
        $uname= $row['user_name'];
        $email= $row['email'];
        $number= $row['PhoneNumber'];
        $pass= $row['Password'];
    
  


?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

<!--Bootstrap CSS link-->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" >
  
</head>
<body>
  
<!--Bootstrap Form -->
<div class="container my-5 ">

<h2>Account Details</h2>

<!--bootstrap form template-->
<form  method="post">

    
    <input type="hidden" name="id" class="form-control" autocomplete="off" value="<?php echo $id?>" placeholder="Enter first name">

    <div class="form-group">
        <label >First Name</label>
        <input type="text" name="fname" class="form-control" autocomplete="off" value="<?php echo $fname?>" placeholder="Enter first name" readonly> 
    </div>

    <div class="form-group">
        <label >Last Name</label>
        <input type="text" name="lname" class="form-control" autocomplete="off" value="<?php echo $lname?>" placeholder="Enter last name" readonly> 
    </div>

    <div class="form-group">
        <label >Userame</label>
        <input type="text" name="username" class="form-control" autocomplete="off" value="<?php echo $uname?>" placeholder="Enter username" readonly> 
    </div>

    <div class="form-group">
        <label >Email</label>
        <input type="email" name="email" class="form-control" autocomplete="off" value="<?php echo $email?>" placeholder="Enter email" readonly> 
    </div>


    <div class="form-group">
        <label >Phone number</label>
        <input type="text" name="number" class="form-control" autocomplete="off" value="<?php echo $number?>" placeholder="Enter number" readonly> 
    </div>

    <div class="form-group">
        <label >Password</label>
        <input type="password" name="password" class="form-control" autocomplete="off" value="<?php echo $pass?>" placeholder="Enter password" readonly> 
    </div>
    
    <a href="editaccount.php"><button type="button"  name="submit" class="btn btn-success my-5 mx-3">Edit</button></a>
    <a href="index.php"><button type="button"  name="submit" class="btn btn-primary mx-3">Home</button></a>
    <a href="logout.php"><button type="button"  name="submit" class="btn btn-primary mx-3">Logout</button></a>
   <a href="deleteaccount.php"><button type="button"  name="delete" class="btn btn-danger mx-3">Delete</button></a>
</form>



</div>




</body>
</html>