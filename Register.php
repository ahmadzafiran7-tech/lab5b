<?php
include 'Database.php';

if(isset($_POST['register'])){

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $accessLevel = $_POST['accessLevel'];

    $sql = "INSERT INTO users(matric, name, password, accessLevel)
            VALUES('$matric','$name','$password','$accessLevel')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Registration Successful');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <img src="https://cdn-icons-png.flaticon.com/512/6681/6681204.png"
         width="80"
         height="80"
         style="margin-bottom: 15px;">

    <h2>User Registration</h2>

    <form method="POST">

        <label>Matric</label>
        <input type="text" name="matric" required>

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Access Level</label>

        <select name="accessLevel" required>

            <option value="" disabled selected>
                Please Select
            </option>

            <option value="Lecturer">
                Lecturer
            </option>

            <option value="Student">
                Student
            </option>

        </select>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <br>

    <a href="Login.php">Go to Login</a>

</div>

</body>
</html>
