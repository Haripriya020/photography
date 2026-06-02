<!DOCTYPE html>
<html>
<head>

<title>Privacy Policy</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f4f4;
}

/* Hero Section */

.hero{
    background:#111;
    color:white;
    text-align:center;
    padding:60px 20px;
    animation:slideUp 1s ease;
}

.hero h1{
    margin:0;
    font-size:50px;
}

.hero p{
    font-size:18px;
}

/* Main Card */

.card{
    width:80%;
    max-width:900px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

/* Privacy Cards */

.privacy-card{
    background:#fafafa;
    padding:20px;
    margin-bottom:20px;
    border-left:5px solid #ff9800;
    border-radius:10px;
}

.privacy-card:nth-child(1){
    animation:slideUp 0.5s ease;
}

.privacy-card:nth-child(2){
    animation:slideUp 1s ease;
}

.privacy-card:nth-child(3){
    animation:slideUp 1.5s ease;
}

.privacy-card:nth-child(4){
    animation:slideUp 2s ease;
}

.privacy-card h3{
    color:#ff9800;
    margin-top:0;
}

/* Button */

.btn{
    display:inline-block;
    padding:12px 25px;
    background:#ff9800;
    color:white;
    text-decoration:none;
    border-radius:30px;
    margin-top:20px;
}

.btn:hover{
    background:#e68900;
}

/* Animation */

@keyframes slideUp{

    from{
        opacity:0;
        transform:translateY(50px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

</style>

</head>

<body>

<div class="hero">

    <h1>Privacy Policy</h1>

    <p>Your Privacy Matters To Us</p>

</div>

<div class="card">

    <div class="privacy-card">

        <h3>📋 Information Collection</h3>

        <p>
        We collect customer information such as
        name, phone number, email address and
        event details only for photography
        booking purposes.
        </p>

    </div>

    <div class="privacy-card">

        <h3>🔒 Data Protection</h3>

        <p>
        Your personal information will never be
        sold, shared or disclosed to third
        parties without your consent.
        </p>

    </div>

    <div class="privacy-card">

        <h3>📸 Photography Usage</h3>

        <p>
        Photographs captured during events may
        be used for portfolio, promotional or
        social media purposes unless the client
        specifically requests otherwise.
        </p>

    </div>

    <div class="privacy-card">

        <h3>📞 Contact Information</h3>

        <p>
        For privacy-related concerns, please
        contact  Photography directly.
        </p>

    </div>

    <center>

        <a href="index.php" class="btn">
            Back To Home
        </a>

    </center>

</div>

</body>
</html>