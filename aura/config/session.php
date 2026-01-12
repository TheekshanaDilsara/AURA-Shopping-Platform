<?php

session_start();

$host="localhost";
$dbUsername="root";
$pw= "";
$dbname="website";

//create connection
$con= new mysqli($host, $dbUsername,$pw, $dbname);

//check the connection
if ($con ->connect_error){
    die("Connection failed: ". $con->connect_error);
}



?>