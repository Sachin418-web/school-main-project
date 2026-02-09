<?php
//connect to the database
$conn=new mysqli("localhost","root","","schooldb");
//check the connection
if($conn->connect_error)
{
    die("Connection Error");
}
?>