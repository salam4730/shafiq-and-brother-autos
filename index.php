
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shafiq & Brothers Autos</title>
<title>Shafiq & Brothers Autos</title>
<link rel="icon" type="image/png" href="images/logo.png">
<meta name="description" content="Shafiq & Brothers Autos in Shuist, Yarkhoon, Upper Chitral. Professional motorcycle repair, 4x4 vehicle services, engine maintenance and quality auto products.">
<meta name="keywords" content="Shafiq and Brothers Autos, motorcycle repair, 4x4 repair, auto workshop, engine service, Upper Chitral, Yarkhoon, Shuist">
<meta property="og:title" content="Shafiq & Brothers Autos">
<meta property="og:description" content="Professional Motorcycle and 4x4 Vehicle Repair Services in Upper Chitral.">
<meta property="og:type" content="website">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
 padding: 0;
    box-sizing: border-box;
}
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: bold;
}

.logo img {
    transition: 0.4s ease;
}

.logo img:hover {
    transform: scale(1.1);
}

.logo:hover {
    color: #c49a3a;
}
html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #151515;
    color: #d4ad58;
}
.logo + div a {
    text-decoration: none;
    transition: all 0.3s ease;
}

.logo + div a:hover {
    color: #c49a3a;
    text-shadow: 0 0 10px rgba(196,154,58,0.5);
}
/* NAVIGATION */

nav {
    width: 100%;
    background: #101010;
    padding: 16px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    border-bottom: 2px solid #c49a3a;
}

.logo {
    font-size: 25px;
    font-weight: 800;
    color: #c49a3a;
    text-shadow: 0 2px 8px rgba(196, 154, 58, 0.35);
}

nav a {
    color: #d4ad58;
    text-decoration: none;
    margin-left: 28px;
    font-size: 15px;
    font-weight: 500;
}
nav a {
    color: #d4ad58;
    text-decoration: none;
    margin-left: 28px;
    font-size: 15px;
    font-weight: 500;
    transition: 0.3s;
}
nav a:hover {
    color: #c49a3a;
    text-decoration: underline;
    text-underline-offset: 6px;
}

/* HERO SECTION */

.hero {
    width: 100%;
    min-height: 500px;

    background:
    linear-gradient(
        90deg,
        rgba(12,12,12,0.88) 0%,
        rgba(12,12,12,0.55) 48%,
        rgba(12,12,12,0.15) 100%
    ),
    url("images/banner.png");

    background-size: cover;
    background-position: center 40%;
    background-repeat: no-repeat;

    display: flex;
    align-items: center;
    padding: 70px 8%;
}
.hero-content {
    max-width: 700px;
    padding: 20px;
    background: rgba(0, 0, 0, 0.25);
    border-radius: 15px;
}

.hero h1 {
    font-size: clamp(40px, 6vw, 68px);
    font-weight: 800;
    line-height: 1.3;
    color: #c49a3a;
    margin-bottom: 22px;
}

.hero h1 span {
    color: #a52a32;
}

.hero p {
    color: #e0d6c2;
    font-size: 17px;
    line-height: 2;
    max-width: 550px;
}
.btn {
    display: inline-block;
    margin-top: 30px;
    padding: 15px 35px;
    background: #c49a3a;
    color: #151515;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 700;
    transition: 0.3s;
}

.btn:hover {
    background: #a52a32;
    transform: translateY(-3px);
}
.btn {
    display: inline-block;
    margin-top: 30px;
    padding: 15px 35px;
    background: #c49a3a;
    color: #151515;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 700;
    transition: 0.3s;
}
/* GENERAL SECTIONS */

.section {
    width: 100%;
    padding: 75px 5%;
    text-align: center;
}

.heading {
    font-size: 36px;
    font-weight: 700;
    color: #c49a3a;
}

.heading span {
    color: #8f252b;
}

.subtitle {
    color: #b9aa91;
    margin: 12px 0 40px;
}

* VEHICLES *//
.vehicles {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
    padding: 30px 0;
    max-width: 1200px;
    margin: auto;
}
.    <div>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#vehicles">Vehicles</a>
    <a href="#services">Services</a>
    <a href="#spareparts">Products</a>
    <a href="#contact">Contact</a>
.vehicle {
    background: #22201d;
    border: 1px solid #c49a3a;
    border-radius: 16px;
    overflow: hidden;
    transition: 0.4s ease;
    box-shadow: 0 5px 20px #00000060;
    cursor: pointer;
}

.vehicle:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px #c49a3a50;
    border-color: #f0c75e;
}

.vehicle:hover {
    transform: translateY(-8px);
    border-color: #c49a3a;
    box-shadow: 0 12px 25px #00000070;
}
.vehicle img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    transition: 0.4s ease;
}

.vehicle:hover img {
    transform: scale(1.06);
}
.vehicle img {
    width: 100%;
    height: 240px;
    object-fit: contain;
    padding: 12px;
    background: #292724;
}
.vehicle h3 {
    padding: 20px;
    color: #f0c75e;
    font-size: 20px;
    text-align: center;
    letter-spacing: 1px;
    border-top: 1px solid #c49a3a;
    transition: 0.3s ease;
}

.vehicle:hover h3 {
    color: white;
}

/* SERVICES */

.services {
    background: #1e1c1a;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
    padding: 30px 0;
    max-width: 1200px;
    margin: auto;
}
.service {
    background: #22201d;
    padding: 35px 20px;
    border-radius: 16px;
    border: 1px solid #5c4728;
    border-bottom: 3px solid #c49a3a;
    transition: 0.4s ease;
    box-shadow: 0 5px 20px #00000050;
    cursor: pointer;
}

.service:hover {
    transform: translateY(-10px);
    border-color: #f0c75e;
    box-shadow: 0 12px 30px #c49a3a40;
}
.service h3 {
    color: #c49a3a;
    margin-bottom: 13px;
}

.service p {
    color: #c5bba9;
    font-size: 14px;
    line-height: 1.8;
}

/* FOOTER */

footer {
    width: 100%;
    background: #0c0c0c;
    text-align: center;
    padding: 45px 15px;
    border-top: 2px solid #7b1e24;
}

footer h2 {
    color: #c49a3a;
    margin-bottom: 12px;
}

footer p {
    color: #b9aa91;
    line-height: 2;
}

/* MOBILE RESPONSIVE */

@media(max-width: 650px) {

    nav {
    flex-direction: column;
    gap: 12px;
    padding: 15px 10px;
    text-align: center;
}

nav > div {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
}

nav a {
    margin: 0;
    font-size: 13px;
}

    nav a {
        margin: 0 7px;
        font-size: 12px;
    }

    .hero {
        min-height: 450px;
        padding: 40px 6%;
        background-position: center;
    }

    .hero h1 {
        font-size: 35px;
    }

    .heading {
        font-size: 28px;
    }
}

/* ENGINE OILS CARD NEW DESIGN */
.product-card {
    background: linear-gradient(145deg, #252525, #111111);
    border: 2px solid #c49a3a;
    border-radius: 15px;
    padding: 30px 22px;
    width: 260px;
    box-shadow: 0 5px 18px rgba(196, 154, 58, 0.18);
    transition: 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(196, 154, 58, 0.35);
}

.product-card h3 {
    margin: 12px 0;
    font-size: 23px;
}

.product-card p {
    color: #cccccc;
    line-height: 1.6;
}
/* WORKSHOP GALLERY */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.gallery-grid img,
.gallery-grid video {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #c49a3a;
}
.gallery-grid img,
.gallery-grid video {
    transition: all 0.4s ease;
    cursor: pointer;
}

.gallery-grid img:hover,
.gallery-grid video:hover {
    transform: scale(1.05);
    filter: brightness(1.15);
    box-shadow: 0 8px 25px rgba(196,154,58,0.5);
}
</style>
</head>
<div id="lightbox" onclick="this.style.display='none'">
    <span style="position:absolute; top:20px; right:30px; font-size:40px; color:white; cursor:pointer;">&times;</span>
    <img id="lightbox-img" style="max-width:90%; max-height:85vh; border:3px solid #c49a3a; border-radius:15px;">
</div>

<style>
#lightbox {
    display:none;
    position:fixed;
    z-index:9999;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.95);
    justify-content:center;
    align-items:center;
    cursor:pointer;
}
</style>

<script>
document.querySelectorAll('.gallery-grid img').forEach(function(img) {
    img.style.cursor = 'pointer';

    img.onclick = function() {
        document.getElementById('lightbox-img').src = this.src;
        document.getElementById('lightbox').style.display = 'flex';
    };
});

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') {
        document.getElementById('lightbox').style.display = 'none';
    }
});
</script>
<body>

<!-- NAVBAR -->

<nav>

<div class="logo">
    <img src="images/logo.png"
    style="width:90px; height:90px; object-fit:contain; vertical-align:middle; margin-right:12px;"
    
</div>


    <div>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#vehicles">Vehicles</a>
    <a href="#services">Services</a>
    <a href="#spareparts">Products</a>
    <a href="#contact">Contact</a>
</div>

</nav>

<!-- HERO -->

<section class="hero" id="home">

    <div class="hero-content">

       


</section>



<!-- ABOUT SECTION -->

<section class="section" id="about" style="background:#151515; color:white; text-align:center; padding:70px 20px;">

    <h2 class="heading">
        ABOUT <span>US</span>
    </h2>

    <p style="color:#ccc; max-width:850px; margin:25px auto; line-height:1.9; font-size:17px;">
        Welcome to Shafiq & Brothers Autos, your trusted
        automobile workshop for motorcycles and 4x4 vehicles.
        We provide quality repair, maintenance and automotive
        solutions with professional care and dedication.
    </p>

    <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:25px; margin-top:35px;">

        <div class="product-card">
            <h3 style="color:#c49a3a;">Our Experience</h3>
            <p>Reliable automotive care and quality workmanship.</p>
        </div>

        <div class="product-card">
            <h3 style="color:#c49a3a;">Our Mission</h3>
            <p>Providing trusted repair and maintenance services.</p>
        </div>

        <div class="product-card">
            <h3 style="color:#c49a3a;">Our Commitment</h3>
            <p>Customer satisfaction and dependable service.</p>
        </div>

        <div class="product-card">
            <h3 style="color:#c49a3a;">Professional Experience</h3>
            <p>Our two car mechanics have professional experience working at Castrol Car Care Center, Gilgit, with verified certificates.</p>
        </div>

        <div class="product-card">
            <h3 style="color:#c49a3a;">Expert Mechanics</h3>
            <p>Two experienced car mechanics and one skilled motorcycle mechanic.</p>
        </div>

        <div class="product-card">
            <h3 style="color:#c49a3a;">Quality Products</h3>
            <p>Quality spare parts, engine oils and automotive products for cars and motorcycles.</p>
        </div>

    </div>

</section>
<!-- END ABOUT SECTION -->

<!-- VEHICLES -->

<section class="section" id="vehicles">

    <h2 class="heading">
        OUR <span>VEHICLES</span>
    </h2>

    <p class="subtitle">
        Explore our motorcycles and 4x4 vehicles
    </p>

    <div class="vehicles">

        <div class="vehicle">
            <img src="images/cd70.png" alt="Honda CD 70">
            <h3>Honda CD 70</h3>
        </div>

        <div class="vehicle">
            <img src="images/cg125.png" alt="Honda CG 125">
            <h3>Honda CG 125</h3>
        </div>

        <div class="vehicle">
            <img src="images/jimny.png" alt="Suzuki Jimny">
            <h3>Suzuki Jimny</h3>
        </div>

        <div class="vehicle">
            <img src="images/ToyotaLoader.png" alt="Toyota Loader">
            <h3>Toyota Loader</h3>
        </div>

    </div>

</section>

<!-- SERVICES -->

<section class="section services" id="services">

    <h2 class="heading">
        OUR <span>SERVICES</span>
    </h2>

    <p class="subtitle">
        Professional care for your vehicles
    </p>

    <div class="service-grid">

        <div class="service">
            <h3>Motorcycle Repair</h3>
            <p>
                Motorcycle repair and maintenance services.
            </p>
        </div>

        <div class="service">
            <h3>4x4 Repair</h3>
            <p>
                Specialized 4x4 vehicle repair and care.
            </p>
        </div>

        <div class="service">
            <h3>Engine Service</h3>
            <p>
                Engine inspection and maintenance.
            </p>
        </div>

        <div class="service">
            <h3>General Maintenance</h3>
            <p>
                Complete vehicle inspection and maintenance.
            </p>
        </div>

    </div>

</section>

<!-- FOOTER -->
<!-- WORKSHOP GALLERY -->
<section class="section" id="gallery">

    <h2 class="heading">
        OUR <span>WORKSHOP GALLERY</span>
    </h2>

    <p class="subtitle">
        A look at our real workshop and repair work
    </p>

    <div class="gallery-grid">

        <img src="images/collection.jpg" alt="Our Collection">

       

        <img src="images/painting.jpg" alt="Vehicle Painting">


        <video controls>
            <source src="videos/after and before.mp4" type="video/mp4">
        </video>

        <video controls>
            <source src="videos/all 4 by 4 repairing time.mp4" type="video/mp4">
        </video>

    </div>

</section>
<footer id="contact">

    <h2>SHAFIQ & BROTHERS AUTOS</h2>

    <p>Your Trusted Automobile Workshop</p>

    <p>
        Motorcycles | 4x4 Vehicles | Repair & Maintenance
    </p>

    <p>
        © 2026 All Rights Reserved
       
        </footer>
    </p>
    <section id="spareparts" style="background:#151515; color:white; padding:60px 20px; text-align:center;">

<h2 style="color:#c49a3a; font-size:32px;">
    Spare Parts & Auto Products
</h2>

<p style="color:#ccc;">
    Quality Products for Motorcycles and 4x4 Vehicles
</p>

<img src="images/spareparts.png.webp"
     alt="Spare Parts and Auto Products"
     style="width:95%; max-width:1100px; border-radius:20px; border:2px solid #c49a3a; box-shadow:0 8px 25px rgba(196,154,58,0.25); transition:0.3s;">
     <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:22px; margin-top:35px;">

<div class="product-card">
<div class="product-icon">⚙️</div>
        <h3 style="color:#c49a3a;">Engine Oils</h3>
        <p>Atlas Engine Oil, Blaze 4T and Car Engine Oils</p>
    </div>


<div class="product-card">
  <div style="font-size:35px; margin-bottom:10px;">🏍️</div>

    <h3 style="color:#c49a3a;">Motorcycle Parts</h3>
    <p>CG125 Tyres, Fuel Tanks, Seats, Seat Covers, Lights and Wiring</p>
</div>

        <div class="product-card">
            <div style="font-size:45px;">🚙</div>
            <h3 style="color:#c49a3a;">Car & 4x4 Parts</h3>
            <p>Fuel Filters, Oil Filters, DUE 8000, Engine Parts and Heater Pipes</p>
        </div>
<div class="product-card">
            <div style="font-size:45px;">🔧</div>
            <h3 style="color:#c49a3a;">Repair & Maintenance</h3>
            <p>Tyre Repair, Oil Change and General Vehicle Maintenance</p>
        </div>

    </div>

</section>
<footer id="contact">
<section id="contact" style="background:#111; color:white; padding:60px 20px; text-align:center;">

    <h2 style="color:#c49a3a; font-size:32px;">
        Contact Shafiq & Brothers Autos
    </h2>

    <p style="color:#ccc;">
        Your Trusted Motorcycle & 4x4 Vehicle Workshop
    </p>

<div style="display:flex; flex-wrap:wrap; justify-content:center; gap:25px; margin-top:40px;">
<div style="background:#1c1c1c; padding:30px 20px; width:230px; border:1px solid #c49a3a; border-radius:15px; box-shadow:0 5px 18px rgba(0,0,0,0.4);">
           <h3 style="color:#c49a3a; font-size:22px;">📞 Phone</h3>
            <p>0345 0506475</p>
            <a href="tel:03450506475" style="display:inline-block; background:#c49a3a; color:#111; padding:10px 22px; border-radius:25px; text-decoration:none; font-weight:bold;">Call Now</a>
        </div>
        <div style="background:#1c1c1c; padding:30px 20px; width:230px; border:1px solid #25D366; border-radius:15px; box-shadow:0 5px 18px rgba(0,0,0,0.4);">
        <h3 style="color:#25D366; font-size:22px;">💬 WhatsApp</h3>
            <p>Chat with us</p>
            <a href="https://wa.me/923450506475" style="display:inline-block; background:#25D366; color:#111; padding:10px 22px; border-radius:25px; text-decoration:none; font-weight:bold;">Chat Now</a>
        </div>
        <div style="background:#1c1c1c; padding:30px 20px; width:230px; border:1px solid #c49a3a; border-radius:15px; box-shadow:0 5px 18px rgba(0,0,0,0.4);">
        <h3 style="color:#c49a3a; font-size:22px;">✉ Email</h3>
            <p>n1547925@gmail.com</p>
            <a href="mailto:n1547925@gmail.com" style="display:inline-block; background:#c49a3a; color:#111; padding:10px 22px; border-radius:25px; text-decoration:none; font-weight:bold;">Send Email</a>
        </div>

    </div>
    <div style="margin-top:40px; color:#eee; line-height:1.8;">
        <h3 style="color:#c49a3a;">📍 Our Location</h3>
        <p>Shuist, Yarkhoon, Upper Chitral, Pakistan</p>

        <h3 style="color:#c49a3a;">🕒 Working Hours</h3>
        <p>Saturday - Thursday: Open</p>
        <p>Friday: Closed</p>


<div style="margin:30px auto 0; max-width:900px;">
    <iframe
      src="https://www.google.com/maps?q=Shafiq+and+brothers+autos,+36.758072,72.951183&z=17&output=embed"
        width="100%"
        height="400"
        style="border:2px solid #c49a3a; border-radius:18px; box-shadow:0 5px 20px rgba(196,154,58,0.25);"
        loading="lazy"
        allowfullscreen>
    </iframe>
</div>

<a href="https://www.google.com/maps?q=36.758072,72.951183"
   target="_blank"
   style="display:inline-block; background:#a52a32; color:white; padding:13px 25px; border-radius:8px; text-decoration:none; margin-top:15px;">
   Open Google Maps
</a>

</div>
</div>
</section>
</footer>
<div style="background:#080808; color:#aaa; text-align:center; padding:20px; border-top:1px solid #c49a3a;">
    <p>© 2026 Shafiq & Brothers Autos. All Rights Reserved.</p>
    <p style="margin-top:8px; color:#c49a3a;">
        Quality Service | Trusted Care | Reliable Repairs
    </p>
</div>
</body>
<!-- PREMIUM LOADER -->
<div id="loader">
    <div class="loader-content">
        <h1>SHAFIQ & BROTHERS</h1>
        <p>AUTOS</p>
        <div class="loader-line"></div>
        <span>LOADING...</span>
    </div>
</div>
</html>

</section>
<a href="https://wa.me/923450506475"
   target="_blank"
   /* PREMIUM LOADING ANIMATION */
#loader {
    position: fixed;
    width: 100%;
    height: 100%;
    background: #151515;
    top: 0;
    left: 0;
    z-index: 99999;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: opacity 0.8s ease, visibility 0.8s ease;
}

.loader-content {
    text-align: center;
    animation: loaderFade 1.5s ease-in-out infinite alternate;
}

.loader-content h1 {
    color: #c49a3a;
    font-size: 28px;
    letter-spacing: 3px;
}

.loader-content p {
    color: white;
    letter-spacing: 6px;
    margin-top: 8px;
}

.loader-content span {
    color: #c49a3a;
    font-size: 12px;
    letter-spacing: 3px;
}

.loader-line {
    width: 180px;
    height: 3px;
    background: #333;
    margin: 25px auto;
    overflow: hidden;
    position: relative;
}

.loader-line::after {
    content: "";
    position: absolute;
    width: 50%;
    height: 100%;
    background: #c49a3a;
    animation: loading 1.2s infinite;
}

@keyframes loading {
    from { left: -50%; }
    to { left: 100%; }
}

@keyframes loaderFade {
    from { opacity: 0.5; }
    to { opacity: 1; }
}

#loader.hide {
    opacity: 0;
    visibility: hidden;
}
   style="position:fixed; bottom:25px; right:25px; background:#25D366; color:white; width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:30px; text-decoration:none; box-shadow:0 4px 12px rgba(0,0,0,0.4); z-index:9999;">
   ☎
</a>
<a href="#home"
/* SCROLL REVEAL ANIMATION */
.reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s ease;
}

.reveal.active {
    opacity: 1;
    transform: translateY(0);
}   
style="position:fixed; bottom:100px; right:25px; background:#c49a3a; color:#111; width:50px; height:50px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:25px; font-weight:bold; text-decoration:none; box-shadow:0 4px 12px rgba(0,0,0,0.4); z-index:9999;">
   ↑
</a>
<script>
window.addEventListener("load", function () {
    setTimeout(function () {
        document.getElementById("loader").classList.add("hide");
    }, 1500);
});
</script>
<script>
const revealElements = document.querySelectorAll(
    "section, .product-card, .vehicle"
);

const revealObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            entry.target.classList.add("active");
            revealObserver.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.15
});

revealElements.forEach(function(element) {
    element.classList.add("reveal");
    revealObserver.observe(element);
});
</script>
</body>
</html>
