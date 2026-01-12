<?php
        //to include admin navbar code
    include("../adminsession.php");
    include ("../../config/db.php");
    
    //get id from edit id link
    $id=$_GET['editid'];

    //select from customer table where id's match
    $sql= "Select * from customers where customer_id=$id";

    //store query result
    $result= mysqli_query($con, $sql);

    //store each row's data in array format
    $row=mysqli_fetch_assoc($result);

    //store each row's data in our variable
    $fname=$row['FirstName'];
    $lname=$row['LastName'];
    $username=$row['user_name'];
    $email=$row['email'];
    $number=$row['PhoneNumber'];
    $password=$row['Password'];

    //if admin clicks submit
    if(isset($_POST['submit']))
    {
        //store our inputs in variables
        $Fname=$_POST['fname'];
        $Lname=$_POST['lname'];
        $Uname=$_POST['username'];
        $Email=$_POST['email'];
        $Number=$_POST['number'];
        $Pass=$_POST['password'];
        
        //update customers table with our inputs for specific customer id
        $sql="update customers set customer_id=$id, FirstName='$Fname', LastName='$Lname', user_name='$Uname', 
        email='$Email', PhoneNumber='$Number', Password='$Pass' where customer_id=$id";

        //store query result 
        $result=mysqli_query($con, $sql);
        
        //if result is true
        if ($result) {
            
            //redirect to dashboard
            header("Location: ../dashboard.php");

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

                                                                                        <!--Display user details through echo-->
            <div class="form-group">
                <label >First Name</label>
                <input type="text" name="fname" class="form-control" autocomplete="off" value=<?php echo $fname ?> placeholder="Enter first name"> 
            </div>

            <div class="form-group">
                <label >Last Name</label>
                <input type="text" name="lname" class="form-control" autocomplete="off" value=<?php echo $lname ?> placeholder="Enter last name"> 
            </div>

            <div class="form-group">
                <label >Userame</label>
                <input type="text" name="username" class="form-control" autocomplete="off" value=<?php echo $username ?> placeholder="Enter username"> 
            </div>

            <div class="form-group">
                <label >Email</label>
                <input type="email" name="email" class="form-control" autocomplete="off" value=<?php echo $email ?> placeholder="Enter email"> 
            </div>


            <div class="form-group">
                <label >Phone number</label>
                <input type="text" name="number" class="form-control" autocomplete="off" value=<?php echo $number ?> placeholder="Enter number"> 
            </div>

            <div class="form-group">
                <label >Password</label>
                <input type="password" name="password" class="form-control" autocomplete="off" value=<?php echo $password ?> placeholder="Enter password"> 
            </div>
            
            <button type="submit"  name="submit" class="btn btn-primary">Edit</button>
        </form>

    

  </div>




    
    
  </body>
</html>
