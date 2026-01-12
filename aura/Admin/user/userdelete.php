<?php
    //database connection and connection to admin session file
    include("../../config/db.php");
    include("../adminsession.php");

    //if user clicks delete 
    if(isset($_GET['deleteid']))
    {
        //store the delete id in our id variable
        $id=$_GET['deleteid'];

        //delete the data which matches that id
        $sql="delete from customers where customer_id=$id";

        //store the query result in this
        $result=mysqli_query($con,$sql);

        //if result is true
        if($result)
        {
            //go back to dashboard
            header("Location: ../dashboard.php");
        }else
        {   
            //error
            die(mysqli_error($con));
        }
    }

?>