<!DOCTYPE html>
<html>
<head>

<title>About Us</title>

<link rel="stylesheet" href="style.css">

<style>

.about-hero{
    min-height:100vh;

    background:
    linear-gradient(
    rgba(0,0,0,0.45),
    rgba(0,0,0,0.45)
    ),
    url('images/about.png');

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.about-card{
    max-width:700px;
    background:rgba(255,255,255,0.92);
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(33, 2, 33, 0.2);
}

.about-card h1{
    margin-top:0;
    text-align:center;
    
    text-shadow:3px 3px 10px rgba(76, 7, 74, 0.5);
}

.about-card p{
    line-height:1.9;
    text-align:justify;
}

.highlight-box{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
    margin-top:40px;
}

.box{
    width:220px;
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(46, 2, 52, 0.1);
    transition:0.3s;
}

.box:hover{
    transform:translateY(-10px);
}

.mission{
    background:rgba(159,73,140,0.15);
    backdrop-filter:blur(10px);
    color:#4a2244;
    padding:30px;
    border-radius:15px;
    margin-top:40px;
    border:1px solid rgba(159,73,140,0.3);
}

.btn-about{
    display:inline-block;
    background:#9f498c;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:30px;
    margin-top:25px;
}

.btn-about:hover{
    background:#7d356d;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<section class="about-hero">

<div class="about-card">

<h1>About Photography</h1>

<p>

At Photography, we believe every moment tells a story.
Our passion is capturing genuine emotions, beautiful memories,
and unforgettable experiences through professional photography.

We specialize in creating timeless photographs that allow you
to relive your most precious moments for years to come. Whether
it is a wedding celebration, family gathering, baby shower,
housewarming event, or creative portrait session, our goal is
to deliver images that reflect authenticity, elegance, and joy.

</p>

<p>

With creativity, dedication, and attention to detail, we strive
to provide a memorable photography experience from the first
consultation to the final delivery of photographs.

</p>

<div class="highlight-box">

<div class="box">
<h3>📸 Creative Vision</h3>
<p>Unique photography style for every client.</p>
</div>

<div class="box">
<h3>⭐ Quality Focus</h3>
<p>High-quality editing and premium output.</p>
</div>

<div class="box">
<h3>🤝 Client First</h3>
<p>Friendly service and personalized experience.</p>
</div>

</div>

<div class="mission">

<h2>Our Mission</h2>

<p>

To transform special moments into timeless memories through
creative photography, professional service, and a commitment
to excellence.

</p>

</div>



</div>

</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>