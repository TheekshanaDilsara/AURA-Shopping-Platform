<?php
        //to include admin user session and db connection 
    include("../adminsession.php");
    include ("../../config/db.php");
    
    //get emp ID from edit link
    $id=$_GET['editid'];

    //select from employee table where id matches
    $sql= "select * from employees where `emp id`= '$id'";

    //store query result
    $result= mysqli_query($con, $sql);

    //store each row's data in array format
    $row=mysqli_fetch_assoc($result);

    //store row data in our variables
    $fname=$row['firstName'];
    $lname=$row['lastName'];
    $username=$row['userName'];
    $email=$row['email'];
    $number=$row['Number'];
   
    //if admin clicks submit button
    if(isset($_POST['submit']))
    {
        //store our changes in variables
        $Fname=$_POST['fname'];
        $Lname=$_POST['lname'];
        $Uname=$_POST['username'];
        $Email=$_POST['email'];
        $Number=$_POST['number'];
        
        
        //update employees table with our data
        $sql="update employees set `emp id`=$id, firstName='$Fname', lastName='$Lname', userName='$Uname', 
        email='$Email', Number='$Number' where `emp id`=$id";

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

            
            <!--Edit button where type is submit-->
            <button type="submit"  name="submit" class="btn btn-primary">Edit</button>
        </form>

    

  </div>




    
    
  </body>
</html>
