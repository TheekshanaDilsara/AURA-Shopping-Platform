<?php
    //start session
    session_start();

    //db connection
    include('../config/db.php');
    
    //if user clicks Login (button type=submit)
    if(isset($_POST['submit']))
    {
        //store username and password entered
        $username=$_POST['username'];
        $password=$_POST['password'];

        //query to select from staff where username and password match
        $sql= "select * from staff where username='$username' and password='$password'";

        //store query result
        $result= mysqli_query($con,$sql);
        
        //count number of rows for result
        $count= mysqli_num_rows($result);

        //if there is a match (count>0 i.e true)
        if($count>0)
        {
            //start session and store username in session variable
            $_SESSION['Username']=$username;
            
            //redirect to dashboard
            header("Location: dashboard.php");
            
            //no code will execute after
            exit();

            

        }else
        {
            //if there is no match redirect back to login page
            echo' <script>
                    window.location.href = "index.php";
                    alert("Login failed. Invalid username or password!!")
                    </script>
                ';
        }

    }else
    {
        header("Location: index.php");
    }
    


?>