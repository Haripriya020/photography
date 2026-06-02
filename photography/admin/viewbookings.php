<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include '../db.php';

$query = "SELECT * FROM bookings";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>View Bookings</title>

    <style>

        body{
            font-family: Arial, sans-serif;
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
        }

    </style>

</head>

<body>

    <h1>Customer Bookings</h1>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Event</th>
            <th>Date</th>
            <th>Location</th>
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

            <td><?php echo $row['phone']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['event_type']; ?></td>

            <td><?php echo $row['event_date']; ?></td>

            <td><?php echo $row['location']; ?></td>

            <td>

                <?php

                if($row['viewed']=="Yes")
                {
                    echo "✅ Viewed";
                }
                else
                {
                    echo "New!";
                }

                ?>

            </td>

            <td>

                <a href="mark_viewed.php?id=<?php echo $row['id']; ?>">
                    Mark viewed
                </a>

                |

                <a href="https://wa.me/91<?php echo $row['phone']; ?>" target="_blank">
                    WhatsApp
                </a>

                |

                <a href="mailto:<?php echo $row['email']; ?>">
                    Email
                </a>

                |

                <a href="deletebookings.php?id=<?php echo $row['id']; ?>">
                    Delete
                </a>

            </td>

        </tr>

        <?php
        }
        ?>

    </table>

</body>

</html>