<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #CFB8A8;
}

header {
    background-color: #AF7857;
    color: #F9F3EC;
    height: 105px;
}

.top-bar {
    display: flex;
    justify-content: flex-end;
    padding: 10px 20px;
    height: 5px;
    font-size: 15px;
}

.top-bar a {
    color: #fff;
    text-decoration: none;
    margin-left: 20px;
    font-size: 22px;
}

.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
}

.logo {
    font-size: 30px;
    font-weight: bold;
    color: #fff;
}

nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    font-size: 20px;
}

nav ul li {
    margin: 0 15px;
}

nav ul li a {
    text-decoration: none;
    color: #fff;
    font-size: 16px;
}

.cart {
    color: #fff;
}


.hero-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 50px 20px;
    background-color: #F7F4F3;
}

.hero-content {
    display: flex;
    align-items: center;
}

.hero-text {
    margin-right: 50px;
}

.hero-buy {
    font-size: 60px;
    color: #8B5D66;
    writing-mode: vertical-rl;
    transform: rotate(180deg);
}

.hero-text h1 {
    font-size: 48px;
    margin: 0;
    color: #2E2E2E;
}

.hero-text p {
    font-size: 20px;
    color: #8B5D66;
}

.hero-image img {
    max-width: 400px;
}

.hero-button {
    margin-top: 20px;
}

.hero-button a {
    text-decoration: none;
    color: #2E2E2E;
    background-color: #fff;
    padding: 15px 30px;
    border: 2px solid #2E2E2E;
    font-size: 18px;
    transition: background-color 0.3s, color 0.3s;
}

.hero-button a:hover {
    background-color: #2E2E2E;
    color: #fff;
}
.dropdown {
    display: inline-block;
}
.dropdown-content {
    display: none;
    position: absolute;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
    background-color: #f9f9f9;
}
.dropdown:hover .dropdown-content {
    display: block;
}
.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    text-align: left;
}
.dropdown:hover .dropbtn {
    background-color: #111;
}
.features {
    display: flex;
    justify-content: space-around;
    padding: 20px;
    background-color: #f9f9f9;
}

.feature {
    text-align: center;
    max-width: 200px;
}
.features h2{
    font-family: Arial, Helvetica, sans-serifs;
    font-size: 25px;
}
.features p{
    font-size: 15px
} 
.feature img {
    width: 50px;
    height: 50px;
}
.gallery {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    padding: 20px;
    background-color: #D6AF9E;
}

.gallery img {
    width: 200px;
    height: auto;
    margin: 10px;
}
.footer {
    background-color: #AF7857;
    color: #F9F3EC;
    text-align: center;
    padding: 10px 10px;
}

.footer-content {
    max-width: 600px;
    margin: 0 auto;
}

.footer h1 {
    font-size: 2.5em;
    margin-bottom: 20px;
}

.footer p {
    font-size: 1.2em;
    margin-bottom: 30px;
}

    </style>
</head>
<body>
    <main class="semi">
        <div class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-buy"></div>
                    <h1>Women Fashion Bags</h1>
                    <p>Bringing the Vibrant Indian Culture to the Modern World</p>
                </div>
                <div class="hero-image">
                    <img src="Henal.jpg" alt="Shopping Woman">
                </div>
            </div>
            <div class="hero-button">
                <a href="category.php">Shop Collection Now</a>
            </div>
        </div>
    </main><br><br><br>
    <section class="features">
        <div class="feature">
            <img src="bicon1.svg" alt="Home Delivery">
            <h2>Home Delivery</h2>
            <p>Elegance carries its own charm, just like a classic bags.</p>
        </div>
        <div class="feature">
            <img src="bicon2.svg" alt="Cash Payment">
            <h2>Cash Payment</h2>
            <p>In the world of fashion, a handbag is your best companion.</p>
        </div>
        <div class="feature">
            <img src="bicon3.svg" alt="Best Offers">
            <h2>Best Offers</h2>
            <p>Invest in a handbag, invest in yourself.</p>
        </div>
        <div class="feature">
            <img src="bicon4.svg" alt="Quality Guarantee">
            <h2>Quality Guarantee</h2>
            <p>Chase your dreams, but don't forget to grab your favorite bag.</p>
        </div>
    </section><br><br><br><h2 style="text-align: center;">Our Gallery </h2>
    <section class="gallery">
        <img src="crv1.jpg" alt="Bag 1">
        <img src="crv2.jpg" alt="Bag 2">
        <img src="crv3.jpg" alt="Bag 3">
        <img src="crv4.jpg" alt="Bag 4">
        <img src="crv.jpg" alt="Bag 5">
        <img src="hpi2.jpg" alt="Bag 6">
    </section><br><br><br>
    <footer class="footer">
        <div class="footer-content">
            <h1>Ethics meets Elegance</h1>
            <p>
            Henal delivers on promises and treats customers like
               family, making every interaction heartfelt. The crew's kindness and 
               smiles made the journey smooth.
            </p>
        </div>
        <p><a href="http://localhost/henalweb/adminfinal/adlogin.php">Admin Login</a></p>
    </footer>
</body>
</html>

