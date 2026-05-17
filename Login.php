<?php
session_start();
include 'Database.php';

if(isset($_POST['login'])){

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE matric='$matric'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['matric'] = $matric;

        header("Location: Display.php");

    } else {

        header("Location: Error.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <img src="https://cdn-icons-png.flaticon.com/512/6681/6681204.png"
         width="80"
         height="80"
         style="margin-bottom: 15px;">

    <h2>User Login</h2>

    <form method="POST">

        <label>Matric</label>
        <input type="text" name="matric" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <br>

    <a href="Register.php">Register Here</a>

</div>

</body>
</html>