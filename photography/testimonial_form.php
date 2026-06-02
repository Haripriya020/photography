<?php

include 'db.php';

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    $query = "INSERT INTO testimonials(name,rating,review)
              VALUES('$name','$rating','$review')";

    mysqli_query($conn,$query);

    echo "<script>alert('Thank You For Your Feedback');</script>";
}

?>

<!DOCTYPE html>

<html>
<head>

<title>Testimonials</title>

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
.testimonial-box{
    width:90%;
    max-width:700px;
    margin:40px auto;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.testimonial-box h2{
    text-align:center;
    color:#301934;
}

input,
textarea{
    width:100%;
    padding:12px;
    margin-top:10px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

textarea{
    height:120px;
    resize:none;
}

.submit-btn{
    width:100%;
    background:#9f498c;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

.submit-btn:hover{
    background:#7d356d;
}

.review-title{
    text-align:center;
    color:#301934;
    margin-top:50px;
}

.testimonial-card{
    width:90%;
    max-width:700px;
    margin:20px auto;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.testimonial-card h3{
    color:#9f498c;
}

.rating{
    color:#ff9800;
    font-size:20px;
}

.review-text{
    color:#555;
    font-style:italic;
}

/* Star Rating */

.rating-box{
    display:flex;
    flex-direction:row-reverse;
    justify-content:center;
    margin:20px 0;
}

.rating-box input{
    display:none;
}

.rating-box label{
    font-size:40px;
    color:#ccc;
    cursor:pointer;
    transition:0.3s;
    width:auto;
    border:none;
    margin:0 3px;
}

.rating-box label:hover,
.rating-box label:hover ~ label{
    color:#ff9800;
}

.rating-box input:checked ~ label{
    color:#ff9800;
}

</style>

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<div class="testimonial-box">

<h2>⭐ Share Your Experience</h2>

<form method="POST">

<input type="text"
    name="name"
    placeholder="Your Name"
    required>

<label><strong>Rate Your Experience</strong></label>

<div class="rating-box">

<input type="radio" name="rating" value="5" id="star5" required>
<label for="star5">★</label>

<input type="radio" name="rating" value="4" id="star4">
<label for="star4">★</label>

<input type="radio" name="rating" value="3" id="star3">
<label for="star3">★</label>

<input type="radio" name="rating" value="2" id="star2">
<label for="star2">★</label>

<input type="radio" name="rating" value="1" id="star1">
<label for="star1">★</label>

</div>

<textarea
name="review"
placeholder="Write your review here..."
required></textarea>

<button type="submit"
     name="submit"
     class="submit-btn">

Submit Review

</button>

</form>

</div>

<h2 class="review-title">

💬 What Our Clients Say

</h2>

<?php

$query = "SELECT * FROM testimonials
          WHERE status='Approved'";

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="testimonial-card">

<h3>
<?php echo $row['name']; ?>
</h3>

<div class="rating">

<?php

for($i=1;$i<=$row['rating'];$i++)
{
    echo "⭐";
}

?>

</div>

<p class="review-text">

"<?php echo $row['review']; ?>"

</p>

</div>

<?php
}
?>
<?php include 'includes/footer.php'; ?>
</body>

</html>
