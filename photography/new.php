<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Photography</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:'Poppins',sans-serif;
background:#ffffff;
color:#222;
}

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:30px 8%;
position:absolute;
width:100%;
z-index:100;
}

.logo{
font-family:'Cormorant Garamond',serif;
font-size:40px;
letter-spacing:5px;
color:#7f5af0;
}

nav ul{
display:flex;
gap:40px;
list-style:none;
}

nav ul li a{
text-decoration:none;
color:#333;
font-size:14px;
}

.btn{
padding:14px 35px;
border:1px solid #7f5af0;
color:#7f5af0;
text-decoration:none;
border-radius:50px;
}

.hero{
height:100vh;
display:flex;
align-items:center;
justify-content:space-between;
padding:0 8%;
background:linear-gradient(to right,#fff,#f8f4ff);
}

.hero-text{
max-width:550px;
}

.hero-text h1{
font-family:'Cormorant Garamond',serif;
font-size:90px;
line-height:90px;
font-weight:600;
color:#4c2e91;
}

.hero-text p{
margin-top:25px;
font-size:18px;
line-height:30px;
color:#666;
}

.hero-btn{
display:inline-block;
margin-top:35px;
background:#7f5af0;
color:white;
padding:16px 40px;
text-decoration:none;
border-radius:50px;
}

.hero img{
width:45%;
border-radius:20px;
box-shadow:0 20px 60px rgba(127,90,240,.2);
}

.section{
padding:120px 8%;
}

.title{
text-align:center;
margin-bottom:70px;
}

.title h2{
font-family:'Cormorant Garamond',serif;
font-size:60px;
color:#4c2e91;
}

.services{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.card{
background:white;
padding:40px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.05);
transition:.3s;
}

.card:hover{
transform:translateY(-10px);
}

.card h3{
margin-bottom:15px;
color:#4c2e91;
}

.gallery{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
}

.gallery img{
width:100%;
height:350px;
object-fit:cover;
border-radius:20px;
}

.contact{
background:#f8f4ff;
text-align:center;
padding:120px 8%;
}

.contact h2{
font-family:'Cormorant Garamond',serif;
font-size:60px;
color:#4c2e91;
}

footer{
padding:30px;
text-align:center;
font-size:14px;
color:#777;
}

@media(max-width:768px){

.hero{
flex-direction:column;
justify-content:center;
text-align:center;
}

.hero img{
width:100%;
margin-top:40px;
}

.hero-text h1{
font-size:60px;
line-height:60px;
}

.gallery{
grid-template-columns:1fr;
}

}

</style>
</head>
<body>

<nav>
<div class="logo">PHOTOGRAPHY</div>

<ul>
<li><a href="#">Home</a></li>
<li><a href="#">About</a></li>
<li><a href="#">Portfolio</a></li>
<li><a href="#">Contact</a></li>
</ul>

<a href="#" class="btn">Book Now</a>
</nav>

<section class="hero">

<div class="hero-text">
<h1>Creating<br>Memories.</h1>

<p>
Luxury Wedding Photography &
Cinematic Films crafted with elegance,
emotion and timeless storytelling.
</p>

<a href="#" class="hero-btn">View Portfolio</a>
</div>

<img src="YOUR_IMAGE.jpg">

</section>

<section class="section">

<div class="title">
<h2>Our Services</h2>
</div>

<div class="services">

<div class="card">
<h3>Wedding Photography</h3>
<p>Capturing timeless moments beautifully.</p>
</div>

<div class="card">
<h3>Cinematic Films</h3>
<p>Luxury wedding storytelling through films.</p>
</div>

<div class="card">
<h3>Pre Wedding</h3>
<p>Creative and elegant couple sessions.</p>
</div>

</div>

</section>

<section class="section">

<div class="title">
<h2>Featured Stories</h2>
</div>

<div class="gallery">
<img src="1.jpg">
<img src="2.jpg">
<img src="3.jpg">
</div>

</section>

<section class="contact">

<h2>Let's Create Something Timeless</h2>

<p style="margin-top:20px;">
Photography • Tamil Nadu
</p>

</section>

<footer>
© 2026  Photography. All Rights Reserved.
</footer>

</body>
</html>
