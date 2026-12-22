<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "consultancy";

// Create connection
$conn = mysqli_connect("localhost", "root", "", "consultancy");
// Check connection
if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());
}else{
     //echo "Connected successfully";
}

// mysqli_close($conn);   
?>