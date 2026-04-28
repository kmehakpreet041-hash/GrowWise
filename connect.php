<?php
session_start();

$server= "localhost";
$uname= "root";
$pwd= "";
$db= "elearndb";

//Create Connection
$conn = new mysqli ($server,$uname,$pwd,$db);

//check connection
if ($conn->connect_error) {
    die("connection failed:  ". $conn->connect_error);
}
//echo "Connected Succesfully" ;
?>