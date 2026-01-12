<?php
    
    //db connection
    include('../config/db.php');
    
    //admin session start
    include("adminsession.php");
    include("adminnavbar.php"); //navbar
    
   
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!--Boxicons Css file-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    
<!--Bootstrap css-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" >

    
</head>
<body>

    

    <!-- Content -->
    <div class="main-content">
        <header>
            <h1>Welcome, Admin!</h1>
           
        </header>

<!--Add Users Button-->
        <div class="Users">
        <button class="btn btn-primary my-5"><a href="adminusers.php" class="text-light">Add User</a></button>


<!--Display Users Details-->
    
        <!--Bootstrap table format-->
        <table class="table">
        <thead><h2>Users</h2>
            <tr>
            <th scope="col">Customer ID</th>
            <th scope="col">First name</th>
            <th scope="col">Last name</th>
            <th scope="col">Username</th>
            <th scope="col">Email</th>
            <th scope="col">Phone Number</th>
            <th scope="col">Operations</th>
            </tr>
        </thead>
        <tbody>



        <?php

        //select data from customer table
        $sql="select * from customers";

        //store query result in variable
        $result=mysqli_query($con, $sql);

        //if result is true
        if($result)
        {   
            //while loop to display information from customer table
            while($row=mysqli_fetch_assoc($result))
            {   
                //storing data from customer table in our own variables
                $id= $row['customer_id'];
                $fname=$row['FirstName'];
                $lname=$row['LastName'];
                $username=$row['user_name'];
                $email=$row['email'];
                $phone=$row['PhoneNumber'];

                //print that stored information from customer table to dashboard
                echo'<tr>
                <th scope="row">'.$id.'</th> 
                <td>'.$fname.'</td>
                <td>'.$lname.'</td>
                <td>'.$username.'</td>
                <td>'.$email.'</td>
                <td>'.$phone.'</td>
                <td>
                <button class="btn btn-primary"><a href="user/useredit.php?editid='.$id.'" class="text-light">Edit</a></button>
                <button class="btn btn-danger"><a href="user/userdelete.php?deleteid='.$id.'" class="text-light">Delete</a></button>
                </td>
                </tr>';
            }
            
        }

        ?>
            
            
        </tbody>
        </table>


<!--Add Product Button--->
        <div class=" Products">
        <button class="btn btn-primary my-5"><a href="adminmen.php" class="text-light">Add Product</a></button>

    <!--Products Display Table-->

        <!--Bootstrap table format-->
        <table class="table">
        <thead><h2>ALL Products</h2>
            <tr>
            <th scope="col">Product ID</th>
            <th scope="col">Name</th>
            <th scope="col">Category</th>
            <th scope="col">Price</th>
            <th scope="col">Image</th>
            </tr>
        </thead>
        <tbody>



        <?php

        //select data from products table
        $sql="select * from products";

        //store query result in variable
        $result=mysqli_query($con, $sql);

        //if result is true
        if($result)
        {   
            //while loop to display information from customer table
            while($row=mysqli_fetch_assoc($result))
            {   
                //storing data from product table in our own variables
                $id= $row['product_id'];
                $name=$row['product_name'];
                $category=$row['category'];
                $price=$row['price'];
                $img=$row['image'];
                

                //print that stored information from product table to dashboard
                echo'<tr>
                <th scope="row">'.$id.'</th> 
                <td>'.$name.'</td>
                <td>'.$category.'</td>
                <td>$'.$price.'</td>
                <td>'.$img.'</td>
                
                <td>
                <button class="btn btn-primary"><a href="products/edit.php?editid='.$id.'" class="text-light">Edit</a></button>
                <button class="btn btn-danger"><a href="products/delete.php?deleteid='.$id.'" class="text-light">Delete</a></button>
                </td>
                </tr>';
            }
            
        }

        ?>
            
            
        </tbody>
        </table>

        <!--Add Employee Button-->
        <div class="Employee">
        <button class="btn btn-primary my-5"><a href="adminemps.php" class="text-light">Add Employee</a></button>


<!--Display Employee Details-->
    
        <!--Bootstrap table format-->
        <table class="table mb-5">
        <thead><h2>Employees</h2>
            <tr>
            <th scope="col">Emp ID</th>
            <th scope="col">First name</th>
            <th scope="col">Last name</th>
            <th scope="col">Username</th>
            <th scope="col">Email</th>
            <th scope="col">Phone Number</th>
            <th scope="col">Operations</th>
            </tr>
        </thead>
        <tbody>



        <?php

        //select data from employees table
        $sql="select * from employees";

        //store query result in variable
        $result=mysqli_query($con, $sql);

        //if result is true
        if($result)
        {   
            //while loop to display information from customer table
            while($row=mysqli_fetch_assoc($result))
            {   
                //storing data from employee table in our own variables
                $id= $row['emp id'];
                $fname=$row['firstName'];
                $lname=$row['lastName'];
                $username=$row['userName'];
                $phone=$row['Number'];
                $email=$row['email'];
                

                //print that stored information from employee table to dashboard
                echo'<tr>
                <th scope="row">'.$id.'</th> 
                <td>'.$fname.'</td>
                <td>'.$lname.'</td>
                <td>'.$username.'</td>
                <td>'.$email.'</td>
                <td>'.$phone.'</td>
                <td>
                <button class="btn btn-primary"><a href="employee/edit.php?editid='.$id.'" class="text-light">Edit</a></button>
                <button class="btn btn-danger"><a href="employee/delete.php?deleteid='.$id.'" class="text-light">Delete</a></button>
                </td>
                </tr>';
            }
            
        }

        ?>
            
            
        </tbody>
        </table>

        <!--Display Order Details-->
    
        <!--Bootstrap table format-->
        <table class="table ">
        <thead>
            <h2>Orders Placed</h2>
            <tr>
            <th scope="col">Order ID</th>
            <th scope="col">Customer ID</th>
            <th scope="col">Product ID</th>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">Address</th>
            <th scope="col">City</th>
            <th scope="col">Zip Code</th>
            <th scope="col">Quantity</th>
            <th scope="col">Total Amount</th>
            <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>



        <?php

        //select data from orders table
        $sql="select * from orders";

        //store query result in variable
        $result=mysqli_query($con, $sql);

        //if result is true
        if($result)
        {   
            //while loop to display information from customer table
            while($row=mysqli_fetch_assoc($result))
            {   
                //storing data from employee table in our own variables
                $id= $row['order_id'];
                $customer=$row['customer_id'];
                $product=$row['product_id'];
                $fname=$row['FirstName'];
                $lname=$row['LastName'];
                $address=$row['Address'];
                $city=$row['City'];
                $zip=$row['Zip'];
                $quantity=$row['quantity'];
                $total=$row['total'];
                
                

                //print that stored information from employee table to dashboard
                echo'<tr>
                <th scope="row">'.$id.'</th> 
                <td>'.$customer.'</td>
                <td>'.$product.'</td>
                <td>'.$fname.'</td>
                <td>'.$lname.'</td>
                <td>'.$address.'</td>
                <td>'.$city.'</td>
                <td>'.$zip.'</td>
                <td>'.$quantity.'</td>
                <td>$'.$total.'</td>
                
                <td>
                <button class="btn btn-warning">Pending...</button>
                <a href="order/delete.php?deleteid='.$id.'"><button class="btn btn-danger">Remove</button></a>
                </td>
                </tr>';
            }
            
        }

        ?>
            
            
        </tbody>
        </table>


    </div>

</body>
</html>




