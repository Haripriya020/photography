<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include '../db.php';

if(isset($_GET['approve']))
{
    $id = $_GET['approve'];

    mysqli_query(
        $conn,
        "UPDATE testimonials
         SET status='Approved'
         WHERE id='$id'"
    );
}

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query(
        $conn,
        "DELETE FROM testimonials
         WHERE id='$id'"
    );
}

$query = "SELECT * FROM testimonials ORDER BY id DESC";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Testimonials</title>

    <style>

        body{
            font-family:Arial,sans-serif;
            margin:20px;
        }

        h1{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:black;
            color:white;
        }

        a{
            text-decoration:none;
            font-weight:bold;
        }

    </style>

</head>

<body>

<h1>⭐ Manage Testimonials</h1>

<table>

<tr>

    <th>ID</th>
    <th>Name</th>
    <th>Rating</th>
    <th>Review</th>
    <th>Status</th>
    <th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['rating']; ?>/5 ⭐</td>

    <td><?php echo $row['review']; ?></td>

    <td>

        <?php

        if($row['status']=="Approved")
        {
            echo "✅ Approved";
        }
        else
        {
            echo "🕒 Pending";
        }

        ?>

    </td>

    <td>

        <a href="?approve=<?php echo $row['id']; ?>">
            ✅ Approve
        </a>

        |

        <a href="?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this testimonial?')">
            🗑 Delete
        </a>

    </td>

</tr>

<?php
}
?>

</table>

<br><br>

<a href="dashboard.php">
    ⬅ Back To Dashboard
</a>

</body>

</html>