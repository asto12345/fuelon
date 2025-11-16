<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About | Fuel On</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #eef7f1;
    overflow-x: hidden;
}

/* ---------------- HERO SECTION ---------------- */
.hero {
    background: linear-gradient(135deg, #1B8D50, #0c4b2a);
    padding: 70px 15px;
    text-align: center;
    color: white;
    position: relative;
}

.logo-animated {
    width: 90px;
    height: 90px;
    background: white;
    border-radius: 50%;
    margin: 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: bounce 2.1s infinite ease-in-out;
    box-shadow: 0 0 20px rgba(255,255,255,0.4);
}

.logo-animated i {
    font-size: 42px;
    color: #1B8D50;
}

@keyframes bounce {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

.hero-title {
    font-size: 34px;
    font-weight: 700;
    margin-top: 20px;
    animation: fadeIn 2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* typing subtitle */
.typing {
    font-size: 17px;
    white-space: nowrap;
    overflow: hidden;
    width: 100%;
    margin: 8px auto;
    animation: typing 4s steps(40), blink .7s infinite;
    border-right: 2px solid #fff;
}

@keyframes typing { from { width: 0; } }
@keyframes blink { 50% { border-color: transparent; } }


/* ---------------- GLOBAL SECTION BOX ---------------- */

.section {
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    animation: fadeUp 1s ease;
    opacity: 0;
    transform: translateY(40px);
}

.section.show {
    opacity: 1;
    transform: translateY(0);
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

.section h2 {
    font-size: 26px;
    color: #157A42;
    margin-bottom: 12px;
    text-align: center;
    position: relative;
}

/* animated underline */
.section h2::after {
    content: "";
    width: 90px;
    height: 4px;
    background: #1B8D50;
    display: block;
    margin: 10px auto;
    border-radius: 5px;
    animation: slideIn 1.4s ease;
}

@keyframes slideIn {
    from { width: 0; }
    to { width: 90px; }
}

.section p {
    text-align: center;
    margin: 0 auto;
    max-width: 820px;
    line-height: 1.8;
    color: #444;
    font-size: 16px;
    animation: fadeInText 1.4s ease;
}

@keyframes fadeInText {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Left/Right Slide Animation */
.slide-left { opacity: 0; transform: translateX(-80px); transition: 1s; }
.slide-right { opacity: 0; transform: translateX(80px); transition: 1s; }

.slide-left.show, .slide-right.show {
    opacity: 1;
    transform: translateX(0);
}


/* ---------------- FEATURES ---------------- */

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px,1fr));
    gap: 25px;
    margin-top: 25px;
}

/* Default Card Style */
.feature-card {
    background: #E9F7EF;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    transition: .3s;
}

.feature-card h3 {
    margin-top: 12px;
    font-size: 18px;
    color: #157A42;
}

.feature-card p {
    font-size: 14px;
    line-height: 1.6;
}

/* Hover Effects */
.feature-card:hover {
    transform: translateY(-10px) scale(1.05);
}

/* ICON SIZE */
.feature-card i {
    font-size: 38px;
    color: #157A42;
    margin-bottom: 10px;
}


/* ---------------- SPECIAL HOVER ANIMATIONS ---------------- */

/* 1️⃣ Superfast Delivery → Car driving */
.feature-card.car:hover i {
    animation: carMove 1.2s ease forwards;
}

@keyframes carMove {
    0% { transform: translateX(0); }
    25% { transform: translateX(20px); }
    50% { transform: translateX(40px); }
    75% { transform: translateX(60px); }
    100% { transform: translateX(80px); }
}

/* 2️⃣ Safety → Shield shaking */
.feature-card.shield:hover i {
    animation: shake 0.7s ease;
}

@keyframes shake {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(7deg); }
    50% { transform: rotate(-7deg); }
    75% { transform: rotate(5deg); }
    100% { transform: rotate(0deg); }
}

/* 3️⃣ Payment → Card flipping */
.feature-card.card:hover i {
    animation: flip 0.8s ease;
}

@keyframes flip {
    from { transform: rotateY(0); }
    to { transform: rotateY(360deg); }
}

/* 4️⃣ Eco friendly → Leaf floating */
.feature-card.leaf:hover i {
    animation: floatUp 1s ease forwards;
}

@keyframes floatUp {
    0% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
    100% { transform: translateY(-15px); }
}


/* ---------------- CONTACT ---------------- */

.contact-box {
    background: #E9F7EF;
    padding: 25px;
    border-radius: 12px;
    border: 2px solid #1B8D50;
    text-align: center;
}

.contact-box p {
    font-size: 16px;
    margin: 6px 0;
    font-weight: 500;
}


/* ---------------- FOOTER ---------------- */
footer {
    margin-top: 30px;
    text-align: center;
    padding: 18px;
    color: #666;
    font-size: 14px;
}

</style>
</head>

<body>

<!-- HERO -->
<div class="hero">
    <div class="logo-animated"><i class="fa-solid fa-gas-pump"></i></div>
    <h1 class="hero-title">Fuel On</h1>
    <p class="typing">Smart • Fast • Doorstep Fuel Delivery</p>
</div>


<!-- WHO WE ARE -->
<div class="section">
    <h2>Who We Are</h2>
    <p class="slide-left">
        Fuel On is your trusted doorstep fuel delivery partner.  
        We eliminate long fuel station queues and bring fuel directly to your home, office or emergency spot.
    </p>
</div>


<!-- OUR MISSION -->
<div class="section">
    <h2>Our Mission</h2>
    <p class="slide-right">
        To make fuel delivery as simple as ordering food — safe, digital, and available anytime.
    </p>
</div>


<!-- OUR VISION -->
<div class="section">
    <h2>Our Vision</h2>
    <p class="slide-left">
        A world where every person receives fuel instantly with just one click —  
        fast, safe and eco-friendly.
    </p>
</div>


<!-- WHY CHOOSE FUEL ON -->
<div class="section">
    <h2>Why Choose Fuel On?</h2>

    <div class="features">

        <div class="feature-card car">
            <i class="fa-solid fa-truck-fast"></i>
            <h3>Superfast Delivery</h3>
            <p>Fuel delivered in minutes with real-time tracking.</p>
        </div>

        <div class="feature-card shield">
            <i class="fa-solid fa-shield-halved"></i>
            <h3>Highly Safe</h3>
            <p>Trained staff + fire-safe equipment.</p>
        </div>

        <div class="feature-card card">
            <i class="fa-solid fa-credit-card"></i>
            <h3>Easy Digital Payments</h3>
            <p>Supports UPI, Card, Wallet & Net Banking.</p>
        </div>

        <div class="feature-card leaf">
            <i class="fa-solid fa-leaf"></i>
            <h3>Eco Friendly</h3>
            <p>Reduced fuel waste and track-friendly operations.</p>
        </div>

    </div>
</div>


<!-- CONTACT -->
<div class="section">
    <h2>Contact Us</h2>

    <div class="contact-box">
        <p><i class="fa-solid fa-envelope"></i> support@fuelon.com</p>
        <p><i class="fa-solid fa-phone"></i> +91 90000 12345</p>
        <p><i class="fa-solid fa-location-dot"></i> Kochi, Kerala</p>
    </div>
</div>

<footer>© 2024 Fuel On — All Rights Reserved.</footer>


<script>
// SCROLL REVEAL (smooth left/right fade)
const revealElements = document.querySelectorAll('.section, .slide-left, .slide-right');

function revealOnScroll() {
    revealElements.forEach(el => {
        const position = el.getBoundingClientRect().top;
        if(position < window.innerHeight - 100){
            el.classList.add('show');
        }
    });
}
window.addEventListener("scroll", revealOnScroll);
revealOnScroll();
</script>

</body>
</html>
