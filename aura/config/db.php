<?php
    //database connection
    $con = mysqli_connect("localhost", "root","", "website");

    if(!$con){
        die("Connection Error!");
    }

?>