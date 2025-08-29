<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
$user_id = $_SESSION['user_id'];
}else{
$user_id = '';
};

?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>about</title>

<link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

<!-- font awesome cdn link  -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

<!-- custom css file link  -->

<link rel="stylesheet" href="css/style.css">
<style>
   /* --- Base Styles --- /
:root {
--main-color: #ffb700;
--black: #333;
--light-color: #666;
--white: #fff;
--border: .2rem solid var(--black);
--box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1);
/ New variables for adjustable hover effects */
--hover-scale: 1.05;
--hover-translateY: -10px;
--hover-translateX: 5px;
--hover-shadow: 0 1.5rem 2.5rem rgba(0, 0, 0, 0.2);
--hover-transition: all 0.3s ease-in-out;
}

{
font-family: 'Rubik', sans-serif;
margin: 0;
padding: 0;
box-sizing: border-box;
outline: none;
border: none;
text-decoration: none;
transition: all .2s linear;
}

html {
font-size: 62.5%;
overflow-x: hidden;
scroll-padding-top: 7rem;
scroll-behavior: smooth;
}

body {
background: var(--light-bg);
}

.heading {
background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)), url(../images/heading-bg.jpg) no-repeat;
background-size: cover;
background-position: center;
text-align: center;
padding-top: 12rem;
padding-bottom: 8rem;
}

.heading h3 {
font-size: 4rem;
color: var(--white);
text-transform: capitalize;
}

.title {
text-align: center;
margin-bottom: 2rem;
text-transform: uppercase;
color: var(--black);
font-size: 4rem;
}

.btn {
display: inline-block;
padding: .9rem 2rem;
border-radius: .5rem;
background-color: var(--main-color);
font-size: 1.7rem;
color: var(--white);
cursor: pointer;
text-transform: capitalize;
margin-top: 1rem;
}

/* --- About Section --- */
.about .row {
display: flex;
align-items: center;
flex-wrap: wrap;
gap: 2rem;
padding: 5rem 9%;
}

.about .row .image {
flex: 1 1 41rem;
}

.about .row .image img {
width: 100%;
}

.about .row .content {
flex: 1 1 41rem;
}

.about .row .content h3 {
font-size: 4rem;
color: var(--black);
text-transform: capitalize;
}

.about .row .content p {
font-size: 1.7rem;
color: var(--light-color);
padding: 1rem 0;
line-height: 2;
}

/* --- Steps Section --- */
.steps {
padding: 5rem 9%;
background-color: #f7f7f7;
}

.steps .box-container {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(25rem, 1fr));
gap: 2rem;
text-align: center;
}

.steps .box-container .box {
background-color: var(--white);
padding: 3rem 2rem;
border-radius: .5rem;
box-shadow: var(--box-shadow);
transform: translateY(0);
transition: var(--hover-transition);
}

.steps .box-container .box img {
height: 15rem;
margin-bottom: 1rem;
}

.steps .box-container .box h3 {
font-size: 2.5rem;
color: var(--black);
text-transform: capitalize;
}

.steps .box-container .box p {
font-size: 1.5rem;
color: var(--light-color);
line-height: 1.8;
padding: 1rem 0;
}

/* --- Reviews Section --- */
.reviews {
padding: 5rem 9%;
}

.reviews .reviews-slider .slide {
padding: 2rem;
text-align: center;
background-color: var(--white);
border-radius: .5rem;
box-shadow: var(--box-shadow);
transform: translateY(0);
transition: var(--hover-transition);
}

.reviews .reviews-slider .slide img {
height: 9rem;
width: 9rem;
border-radius: 50%;
}

.reviews .reviews-slider .slide p {
font-size: 1.5rem;
color: var(--light-color);
line-height: 1.8;
padding: 1rem 0;
}

.reviews .reviews-slider .slide .stars {
font-size: 1.7rem;
color: var(--main-color);
}

.reviews .reviews-slider .slide h3 {
font-size: 2rem;
color: var(--black);
margin-top: 1rem;
text-transform: capitalize;
}

.swiper-pagination-bullet-active {
background-color: var(--main-color);
}

/* --- Footer Section (Basic Style) --- */
.footer {
background: var(--black);
padding: 5rem 9%;
}

.footer .box-container {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(25rem, 1fr));
gap: 2rem;
}

.footer .box-container .box h3 {
font-size: 2.5rem;
color: var(--white);
text-transform: capitalize;
margin-bottom: 2rem;
}

.footer .box-container .box a {
display: block;
font-size: 1.7rem;
color: var(--light-color);
text-transform: capitalize;
padding: .5rem 0;
transform: translateX(0);
transition: var(--hover-transition);
}

/* --- MEDIA QUERIES --- */
@media (max-width:991px) {
html {
font-size: 55%;
}
}

@media (max-width:768px) {
.about .row .image {
display: none;
}
}

@media (max-width:450px) {
html {
font-size: 50%;
}
}

/* --- HOVER EFFECTS (Added and enhanced) --- */

/* Adding a subtle hover effect to the 'our menu' button */
.about .row .content .btn {
transition: var(--hover-transition);
}

.about .row .content .btn:hover {
transform: scale(var(--hover-scale));
background-color: #fca311;
box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.2);
}

/* Adding a hover effect to the steps boxes */
.steps .box-container .box:hover {
transform: translateY(var(--hover-translateY));
box-shadow: var(--hover-shadow);
}

/* Adding a hover effect to the reviews slides */
.reviews .reviews-slider .slide:hover {
transform: translateY(var(--hover-translateY));
box-shadow: var(--hover-shadow);
}

/* Adding a hover effect to the footer links */
.footer .box-container .box a:hover {
color: var(--main-color);
transform: translateX(var(--hover-translateX));
}
</style>

</head>
<body>

<!-- header section starts  -->

<?php include 'components/user_header.php'; ?>

<!-- header section ends -->


<!-- about section starts  -->

<section class="about">

<div class="row">

  <div class="image">
     <img src="images/about-img.svg" alt="">
  </div>

  <div class="content">
     <h3>why choose us?</h3>
     <p>Choose Delicio for fresh, locally-sourced ingredients, a wide variety of global cuisines, quick and reliable delivery, customizable options, eco-friendly packaging, exceptional customer service, and rewarding loyalty perks.</p>
     <a href="menu.php" class="btn">our menu</a>
  </div>

</div>

</section>

<!-- about section ends -->

<!-- steps section starts  -->

<section class="steps">

<h1 class="title">simple steps</h1>

<div class="box-container">

  <div class="box">
     <img src="images/step-1.png" alt="">
     <h3>choose order</h3>
     <p>Explore our diverse selection of global cuisines and find your favorite dishes.</p>
  </div>

  <div class="box">
     <img src="images/step-2.png" alt="">
     <h3>fast delivery</h3>
     <p>Use our real-time tracking to follow your order from our kitchen to your doorstep.</p>
  </div>

  <div class="box">
     <img src="images/step-3.png" alt="">
     <h3>enjoy food</h3>
     <p> Sit back, relax, and enjoy your freshly prepared meal from Delicio!</p>
  </div>

</div>

</section>

<!-- steps section ends -->

<!-- reviews section starts  -->

<section class="reviews">

<h1 class="title">customer's reivews</h1>

<div class="swiper reviews-slider">

  <div class="swiper-wrapper">

     <div class="swiper-slide slide">
        <img src="images/pic-1.png" alt="">
        <p>"Delicio's portion sizes are generous, offering great value for money."</p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Salman Khan</h3>
     </div>

     <div class="swiper-slide slide">
        <img src="images/pic-2.png" alt="">
        <p>"I've tried many Thai food delivery options, and Delicio is hands down the best in town!"</p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Pooja Sharma</h3>
     </div>

     <div class="swiper-slide slide">
        <img src="images/pic-3.png" alt="">
        <p>"Delicio never fails to impress with their quick delivery and delicious Thai cuisine."</p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Basanta Chapagain</h3>
     </div>

     <div class="swiper-slide slide">
        <img src="images/pic-4.png" alt="">
        <p>"I appreciate Delicio's customizable options; it allows me to tailor my meal perfectly." </p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Siddhi Mridula</h3>
     </div>

     <div class="swiper-slide slide">
        <img src="images/pic-5.png" alt="">
        <p>"For anyone looking for healthy food options, Delicio is the answer!"</p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Nitesh Karna</h3>
     </div>

     <div class="swiper-slide slide">
        <img src="images/sakshi.png" alt="">
        <p>"The customer service at Delicio is exceptional; they always go the extra mile." </p>
        <div class="stars">
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Sakshi Karna</h3>
     </div>

  </div>

  <div class="swiper-pagination"></div>

</div>

</section>

<!-- reviews section ends -->

<!-- footer section starts  -->

<?php include 'components/footer.php'; ?>

<!-- footer section ends -->

<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->

<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
loop:true,
grabCursor: true,
spaceBetween: 20,
pagination: {
el: ".swiper-pagination",
clickable:true,
},
breakpoints: {
0: {
slidesPerView: 1,
},
700: {
slidesPerView: 2,
},
1024: {
slidesPerView: 3,
},
},
});

</script>

</body>
</html>