<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include '../db.php';

$total_bookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings")
);

$new_bookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings WHERE viewed='No'")
);

$viewed_bookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings WHERE viewed='Yes'")
);

?>

<!DOCTYPE html>

<html>
<head>

<title>Admin Dashboard</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;

    background:
    linear-gradient(
    rgba(0,0,0,0.4),
    rgba(0,0,0,0.4)
    ),
    url('../images/about.png');

    background-size:cover;
    background-position:center;
    min-height:100vh;
}

.admin-header{
    background:#301934;
    color:white;
    text-align:center;
    padding:25px;
}

.admin-header h1{
    margin:0;
}

.dashboard{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:25px;
    padding:50px 20px;
}

.card{
    width:250px;
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-10px);
}

.card h2{
    color:#9f498c;
    margin-bottom:10px;
}

.card p{
    font-size:40px;
    font-weight:bold;
    color:#301934;
}

.admin-links{
    text-align:center;
    padding-bottom:40px;
}

.admin-links a{
    display:inline-block;
    background:#9f498c;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    margin:10px;
    border-radius:10px;
    font-weight:bold;
}

.admin-links a:hover{
    background:#7d356d;
}

</style>

</head>

<body>

<div class="admin-header">
<h1>Photography Admin Dashboard</h1>
</div>

<div class="dashboard">

<div class="card">
<h2>📸 Total Bookings</h2>
<p><?php echo $total_bookings; ?></p>
</div>

<div class="card">
<h2>🆕 New Bookings</h2>
<p><?php echo $new_bookings; ?></p>
</div>

<div class="card">
<h2>✅ Viewed Bookings</h2>
<p><?php echo $viewed_bookings; ?></p>
</div>

</div>

<div class="admin-links">

<a href="viewbookings.php">
📋 View Bookings
</a>

<a href="view_testimonials.php">
⭐ Manage Testimonials
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

</body>
</html>
