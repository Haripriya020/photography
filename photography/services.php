<!DOCTYPE html>
<html>
<head>

<title>Our Services</title>

<link rel="stylesheet" href="style.css">

<style>

.services-header{
    text-align:center;
    padding:50px 20px;
}

.services-header h1{
    color:#301934;
    font-size:55px;
    font-weight:bold;
    letter-spacing:1px;
    margin-bottom:10px;
    text-shadow:3px 3px 10px rgba(0,0,0,0.5);
}

.services-header p{
    font-size:20px;
    color:#555;
}

.services-container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:25px;
    max-width:1300px;
    margin:auto;
    padding:20px;
}

.service-card{
    width:200px;
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.service-card:hover{
    transform:translateY(-10px);
}

.service-card h3{
    color:#9f498c;
}

.service-card p{
    font-size:16px;
    line-height:1.6;
}

.service-card h4{
    color:#301934;
    font-size:18px;
    margin-top:15px;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="services-header">

    <h1>Our Photography Services</h1>

    <p>
        Capturing life's most precious moments with creativity,
        professionalism and passion.
    </p>

</div>

<div class="services-container">

    <div class="service-card">
        <h3>💍 Wedding Photography</h3>
        <p>Capture every beautiful moment of your special day.</p>
        <h4>Starting From ₹15,000</h4>
    </div>

    <div class="service-card">
        <h3>❤️ Pre-Wedding Shoot</h3>
        <p>Creative and romantic couple photography before marriage.</p>
        <h4>Starting From ₹8,000</h4>
    </div>

    <div class="service-card">
        <h3>🌅 Post-Wedding Shoot</h3>
        <p>Romantic and memorable shoots after marriage.</p>
        <h4>Starting From ₹5,000</h4>
    </div>

    <div class="service-card">
        <h3>👶 Baby Shower Photography</h3>
        <p>Celebrate the joy of welcoming a new family member.</p>
        <h4>Starting From ₹5,000</h4>
    </div>

    <div class="service-card">
        <h3>🏠 Housewarming Photography</h3>
        <p>Capture the happiness of your new home celebration.</p>
        <h4>Starting From ₹5,000</h4>
    </div>

    <div class="service-card">
        <h3>🎂 Birthday Photography</h3>
        <p>Create lasting memories of birthday celebrations.</p>
        <h4>Starting From ₹4,000</h4>
    </div>

    <div class="service-card">
        <h3>👨‍👩‍👧 Family Photography</h3>
        <p>Timeless portraits with your loved ones.</p>
        <h4>Starting From ₹3,000</h4>
    </div>

    <div class="service-card">
        <h3>👗 Model Photography</h3>
        <p>Professional fashion and portfolio photography.</p>
        <h4>Starting From ₹6,000</h4>
    </div>

    <div class="service-card">
        <h3>🎭 Portfolio Shoot</h3>
        <p>Build a stunning portfolio for personal branding.</p>
        <h4>Starting From ₹5,000</h4>
    </div>

    <div class="service-card">
        <h3>🏢 Corporate Event Photography</h3>
        <p>Professional coverage of business events and functions.</p>
        <h4>Starting From ₹10,000</h4>
    </div>

    <div class="service-card">
        <h3>🎬 Advertisement Photography</h3>
        <p>Creative commercial and promotional photography.</p>
        <h4>Starting From ₹2,000</h4>
    </div>

    <div class="service-card">
        <h3>🎥 Cinematic Videography</h3>
        <p>High-quality cinematic videos for memorable events.</p>
        <h4>Starting From ₹20,000</h4>
    </div>

</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>