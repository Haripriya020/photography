<!DOCTYPE html>

<html>
<head>

<title>Contact Us</title>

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

.contact-card{
    width:90%;
    max-width:700px;
    margin:50px auto;
    background:rgba(255,255,255,0.95);
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.contact-card h2{
    text-align:center;
    color:#301934;
    margin-bottom:30px;
}

.contact-item{
    background:#fafafa;
    padding:15px;
    margin-bottom:15px;
    border-left:5px solid #9f498c;
    border-radius:10px;
}

.whatsapp-btn{
    display:block;
    text-align:center;
    background:#25D366;
    color:white;
    text-decoration:none;
    padding:15px;
    border-radius:10px;
    margin-top:20px;
    font-weight:bold;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="contact-card">

<h2>Contact Photography</h2>

<div class="contact-item">
📞 <strong>Phone</strong><br>
+91 *********4
</div>

<div class="contact-item">
📧 <strong>Email</strong><br>
photography@gmail.com
</div>



<div class="contact-item">
🕒 <strong>Working Hours</strong><br>
9:00 AM - 9:00 PM
</div>

<a href="https://wa.me/91*********4" target="_blank" class="whatsapp-btn">
💬 WhatsApp Us
</a>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>
