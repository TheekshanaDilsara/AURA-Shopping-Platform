
 <?php

    session_start();
    include("config/db.php");

    if(!isset($_SESSION['Uname']))
    {
        header("Location: Lform.php");
        exit();
    }

    $currentuser= $_SESSION['Uname'];
    $sql= "select * from customers where user_name= '$currentuser'";
    $result= mysqli_query($con, $sql);
    

    if($row=mysqli_fetch_assoc($result))
    {
        $ID= $row['customer_id'];

        
           // Delete related records in orders
            $deleteOrdersSql = "DELETE FROM orders WHERE customer_id='$ID'";
            mysqli_query($con, $deleteOrdersSql);

            // // Delete related records in payments
            // $deletePaymentsSql = "DELETE FROM payment WHERE customer_id='$ID'";
            // mysqli_query($con, $deletePaymentsSql);

            // Now delete the customer
            $csql = "DELETE FROM customers WHERE customer_id='$ID'";
            $newresult = mysqli_query($con, $csql);


            if($newresult)
            {
                // Destroy all session variables
            $_SESSION = array(); // Clear session variables
            session_destroy(); // Destroy the session

                echo'<script>
                    alert("Account has been deleted!");
                    window.location.href= "index.php";
                    </script>';
            }else
            {
                echo'<script>
                    alert("Account deletion unsuccessful!");
                    window.location.href= "account.php";
                    </script>';
            }

        
    
    }else
    {
        die(mysqli_error($con));
    }
    
    


    
   


?> 
