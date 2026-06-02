<?php

include 'db.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $event_type = $_POST['event_type'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];
    $message = $_POST['message'];

    $sql = "INSERT INTO bookings
    (name,phone,email,event_type,event_date,location,message)
    VALUES
    ('$name','$phone','$email','$event_type','$event_date','$location','$message')";

    mysqli_query($conn,$sql);
    $mail = new PHPMailer(true);

try{

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'internshipproject234@gmail.com';

$mail->Password = 'gxdtgqapigjwtvln';

$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

$mail->Port = 587;

$mail->setFrom(
'internshipproject234@gmail.com',
' Photography'
);

$mail->addAddress(
'internshipproject234@gmail.com'
);

$mail->Subject = 'New Booking Received';

$mail->Body = "

Name: $name

Phone: $phone

Email: $email

Event: $event_type

Date: $event_date

Location: $location

Customer Message: $message

";

$mail->send();

}
catch(Exception $e)
{
echo $mail->ErrorInfo;
}


    echo "<script>
    alert('Booking Submitted Successfully');
    window.location='booking.php';
    </script>";
}

?>

<!DOCTYPE html>

<html>
<head>

<title>Book Your Event</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    font-family:Arial,sans-serif;

    background:
    linear-gradient(
    rgba(0,0,0,0.35),
    rgba(0,0,0,0.35)
    ),
    url('images/about.png');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}
.booking-card{
    width:90%;
    max-width:700px;
    margin:40px auto;
    background:rgba(255,255,255,0.95);
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.booking-card h2{
    text-align:center;
    color:#301934;
    margin-bottom:10px;
}

.form-title{
    text-align:center;
    color:#666;
    margin-bottom:25px;
}

.booking-card input,
.booking-card select,
.booking-card textarea{
    width:100%;
    padding:14px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:10px;
    box-sizing:border-box;
    font-size:15px;
}

.booking-card textarea{
    height:120px;
    resize:none;
}

.booking-card button{
    width:100%;
    padding:15px;
    background:#9f498c;
    color:white;
    border:none;
    border-radius:10px;
    font-size:18px;
    cursor:pointer;
}

.booking-card button:hover{
    background:#7d356d;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="booking-card">

<h2>📸 Book Your Event</h2>

<p class="form-title">
Fill in the details and we'll contact you soon.
</p>

<form method="POST">

<input
type="text"
name="name"
placeholder="Your Name"
required>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<input
type="email"
name="email"
placeholder="Email Address"
required>

<select name="event_type" required>

<option value="">
Select Event Type
</option>

<option>
💍 Wedding Photography
</option>

<option>
❤️ Pre-Wedding Photography
</option>

<option>
🌅 Post-Wedding Photography
</option>

<option>
👶 Baby Shower Photography
</option>

<option>
🏠 Housewarming Photography
</option>

<option>
🎂 Birthday Photography
</option>

<option>
👨‍👩‍👧 Family Photography
</option>

<option>
👗 Model Shoot
</option>

<option>
🎭 Portfolio Shoot
</option>

<option>
🎬 Advertisement Shoot
</option>

<option>
🎥 Short Film Shoot
</option>

</select>

<input
type="date"
name="event_date"
required>

<input
type="text"
name="location"
placeholder="Event Location"
required>

<textarea
name="message"
placeholder="Tell us about your event"></textarea>

<button
type="submit"
name="submit">

Book Now

</button>

</form>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
