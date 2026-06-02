<?php

include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM bookings WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location:viewbookings.php");
exit();

?>