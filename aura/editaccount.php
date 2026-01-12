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
  $count= mysqli_num_rows($result);

  
   $row=mysqli_fetch_assoc($result);
    
        $id= $row['customer_id'];
        $fname= $row['FirstName'];
        $lname= $row['LastName'];
        $uname= $row['user_name'];
        $email= $row['email'];
        $number= $row['PhoneNumber'];
        $pass= $row['Password'];
    
  
  if(isset($_POST['submit']))
  {
    $Fname= $_POST['fname'];
    $Lname= $_POST['lname'];
    $Uname= $_POST['username'];
    $Email= $_POST['email'];
    $Number= $_POST['number'];
    $Pass= $_POST['password'];

    $query="update customers set customer_id=$id, FirstName='$Fname', LastName='$Lname', user_name='$Uname', 
        email='$Email', PhoneNumber='$Number', Password='$Pass' where customer_id=$id";

        $Result=mysqli_query($con, $query);
        

        if ($Result) {

            if ($new_uname !== $Uname) {
                
                $_SESSION['Uname'] = $Uname;
            }
            
            echo'<script>
                alert("Account details updated!");
                window.location.href= "account.php";
                </script>';

        }else
        {
            die(mysqli_error($con));
        }

    
  }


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

<h2>Edit Account Details</h2>

<!--bootstrap form template-->
<form  method="post">

    
    <input type="hidden" name="id" class="form-control" autocomplete="off" value="<?php echo $id?>" placeholder="Enter first name">

    <div class="form-group">
        <label >First Name</label>
        <input type="text" name="fname" class="form-control" autocomplete="off" value="<?php echo $fname?>" placeholder="Enter first name"> 
    </div>

    <div class="form-group">
        <label >Last Name</label>
        <input type="text" name="lname" class="form-control" autocomplete="off" value="<?php echo $lname?>" placeholder="Enter last name"> 
    </div>

    <div class="form-group">
        <label >Userame</label>
        <input type="text" name="username" class="form-control" autocomplete="off" value="<?php echo $uname?>" placeholder="Enter username"> 
    </div>

    <div class="form-group">
        <label >Email</label>
        <input type="email" name="email" class="form-control" autocomplete="off" value="<?php echo $email?>" placeholder="Enter email"> 
    </div>


    <div class="form-group">
        <label >Phone number</label>
        <input type="text" name="number" class="form-control" autocomplete="off" value="<?php echo $number?>" placeholder="Enter number"> 
    </div>

    <div class="form-group">
        <label >Password</label>
        <input type="text" name="password" class="form-control" autocomplete="off" value="<?php echo $pass?>" placeholder="Enter password"> 
    </div>
    
    <button type="submit"  name="submit" class="btn btn-success my-5 mx-3">Submit</button>
    <a href="account.php"><button type="button"  name="submit" class="btn btn-primary mx-3">Back</button></a>
    
</form>



</div>




</body>
</html>