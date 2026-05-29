<?php
session_start();

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost","root","","ghiras_db");

if($conn->connect_error){
    die("Database connection failed: ".$conn->connect_error);
}
?>