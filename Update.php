<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: Login.php");
}

include 'Database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $accessLevel = $_POST['accessLevel'];

    $update = "UPDATE users
               SET matric='$matric',
               name='$name',
               accessLevel='$accessLevel'
               WHERE id='$id'";

    mysqli_query($conn, $update);

    header("Location: Display.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Update User</h2>

    <form method="POST">

        <label>Matric</label>

        <input type="text"
               name="matric"
               value="<?php echo $row['matric']; ?>"
               required>

        <label>Name</label>

        <input type="text"
               name="name"
               value="<?php echo $row['name']; ?>"
               required>

        <label>Access Level</label>

        <select name="accessLevel">

            <option value="Lecturer"
            <?php
            if($row['accessLevel'] == 'Lecturer'){
                echo "selected";
            }
            ?>>
            Lecturer
            </option>

            <option value="Student"
            <?php
            if($row['accessLevel'] == 'Student'){
                echo "selected";
            }
            ?>>
            Student
            </option>

        </select>

        <button type="submit" name="update">
            Update
        </button>

        <br><br>

        <a href="Display.php">Cancel</a>

    </form>

</div>

</body>
</html>