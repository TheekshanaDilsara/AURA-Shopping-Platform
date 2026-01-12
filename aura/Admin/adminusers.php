<?php
    //include session
    include("adminsession.php");

    //db connection
    include ("../config/db.php");

    //include navbar
    include("adminnavbar.php");
    
    //if user submits
    if(isset($_POST['submit']))
    {
        //store inputs in these variables
        $fname=$_POST['fname'];
        $lname=$_POST['lname'];
        $username=$_POST['username'];
        $email=$_POST['email'];
        $number=$_POST['number'];
        $password=$_POST['password'];
        
        //insert these inputs into customers table
        $sql="insert into customers (FirstName, LastName, user_name, email, PhoneNumber, password) values('$fname','$lname', '$username', '$email', '$number', '$password')";

        //store query result
        $result=mysqli_query($con, $sql);
        
        //if result is true
        if ($result) {
            //redirect to dashboard
            header("Location: dashboard.php");

        }else
        {
            //error
            die(mysqli_error($con));
        }

        
        
    }

    
    
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users</title>

<!--Bootstrap css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" >

  </head>
  <body>

  <div class="container my-5 ">

        <!--bootstrap form template-->
        <form  method="post">

            <div class="form-group">
                <label >First Name</label>
                <input type="text" name="fname" class="form-control" autocomplete="off" placeholder="Enter first name"> 
            </div>

            <div class="form-group">
                <label >Last Name</label>
                <input type="text" name="lname" class="form-control" autocomplete="off" placeholder="Enter last name"> 
            </div>

            <div class="form-group">
                <label >Userame</label>
                <input type="text" name="username" class="form-control" autocomplete="off" placeholder="Enter username"> 
            </div>

            <div class="form-group">
                <label >Email</label>
                <input type="email" name="email" class="form-control" autocomplete="off" placeholder="Enter email"> 
            </div>


            <div class="form-group">
                <label >Phone number</label>
                <input type="text" name="number" class="form-control" autocomplete="off" placeholder="Enter number"> 
            </div>

            <div class="form-group">
                <label >Password</label>
                <input type="text" name="password" class="form-control" autocomplete="off" placeholder="Enter password"> 
            </div>
            
            <button type="submit"  name="submit" class="btn btn-primary">Submit</button>
        </form>

    

  </div>




    
    
  </body>
</html>
