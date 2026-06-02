<?php

include '../db.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"UPDATE bookings
SET viewed='Yes'
WHERE id='$id'"
);

header("Location:viewbookings.php");
exit();

?>