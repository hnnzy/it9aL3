<?php
$host = "localhost";
$user = "root";       // default for XAMPP/Laragon
$pass = "";           // usually empty
$db = "crud";         // your database name

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>