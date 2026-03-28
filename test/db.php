<?php
$conn = new mysqli("localhost", "root", "", "agro");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>