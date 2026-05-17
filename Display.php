<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: Login.php");
}

include 'Database.php';

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container" style="width: 900px; text-align: left;">

    <!-- ICON -->
    <div style="text-align:center;">
        <img src="https://cdn-icons-png.flaticon.com/512/8532/8532938.png"
             width="80"
             height="80">
    </div>

    <!-- TITLE -->
    <div style="text-align:center;">
        <h2>User List</h2>
    </div>

    <table>

        <tr>
            <th style="text-align:left;">Matric</th>
            <th style="text-align:left;">Name</th>
            <th style="text-align:left;">Access Level</th>
            <th style="text-align:left;">Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>
            <td style="text-align:left;">
                <?php echo $row['matric']; ?>
            </td>

            <td style="text-align:left;">
                <?php echo $row['name']; ?>
            </td>

            <td style="text-align:left;">
                <?php echo $row['accessLevel']; ?>
            </td>

            <td style="text-align:left;">

                <a href="update.php?id=<?php echo $row['id']; ?>">
                    Update
                </a>

                |

                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure to delete this user?')">
                    Delete
                </a>

            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <!-- LOGOUT -->
    <div style="text-align:center;">
        <a href="Logout.php">
            <button style="width: 120px;">
                Logout
            </button>
        </a>
    </div>

</div>

</body>
</html>