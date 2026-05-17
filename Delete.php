<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: Login.php");
}

include 'Database.php';

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id='$id'";

mysqli_query($conn, $sql);

header("Location: Display.php");
?>