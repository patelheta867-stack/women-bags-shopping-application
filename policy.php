<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}
body {
    background-color: #CFB8A8;
}
.container {
    width: 90%;
    margin: 0 auto;
    max-width: 1200px;
}

.cta-button {
    background-color: #a67c52;
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-left: 20px;
}

.hero {
    background: url('path/to/hero-image.jpg') no-repeat center center/cover;
    color: #fff;
    text-align: center;
    padding: 150px 0;
    background-color: #f5e8df;
    color: #333;
}

.hero h1 {
    font-size: 48px;
    margin-bottom: 10px;
}

.hero p {
    font-size: 20px;
    margin-bottom: 20px;
}

.services {
    padding: 50px 0;
    text-align: center;
}

.services h2 {
    font-size: 36px;
    margin-bottom: 50px;
}

.service-items {
    display: flex;
    justify-content: space-between;
}

.service-item {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    flex: 1;
    margin: 0 10px;
    text-align: center;
}

.service-item img {
    width: 100%;
    border-radius: 10px;
}

.service-item h3 {
    font-size: 24px;
    margin: 20px 0 10px;
}

.service-item p {
    font-size: 16px;
    margin-bottom: 20px;
}

.service-button {
    background-color: #a67c52;
    color: #fff;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
}
.promotion {
    text-align: center;
    background-color: #CFB8A8;
    padding: 2em;
}

.promotion h1 {
    font-size: 1.5em;
    margin-bottom: 1em;
}

.promotion p {
    font-size: 1em;
    line-height: 1.5;
    color: #333;
}

.view-more {
    display: inline-block;
    margin-top: 1.5em;
    padding: 0.5em 1em;
    color: #fff;
    background-color: #a67c52;
    text-decoration: none;
    border-radius: 4px;
}

.view-more:hover {
    background-color: #b2885e;
}

    </style>
</head>
<body>
<br><br>
    <section class="hero" style="background-image: url('fhpi1.jpg');">
        <div class="container">
            <h1>Effortlessly defining the modern Indian classic</h1>
            <p>Proud but Humble</p>
            <a href="category.php" class="cta-button">Shop Now</a>
        </div>
    </section><br><br><br>
    
    <section class="promotion">
        <h1>Terms and Conditions</h1>
        <p>Take atmost care to give you a good shopping experience.
    We do not offer exchange or refund on our Bags.
    All orders will be dispatched within the day of placing the order. We send them via standard courier partners and share a tracking link. Most deliveries happen within 1-2 working days.
    We will try to dispatch the bag as soon as we can and Shopping on our website is 100% safe and secure.We take customer data privacy very seriously.
    Payment method is default cash on Delivery.
    Cash to be paid before accepting and opening the parcel.</p>
        <a href="index.php" class="view-more">VIEW MORE</a>
    </section><br><br><br>
    <?php include 'footer.php'; ?>
    <!--<section class="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="service-items">
                <div class="service-item">
                    <img src="hpi5.jpg" alt="Custom Bouquets">
                    <h3>Self Aware</h3>
                    <p>We make conscious choices and want to take consumers along with us in lifestyle.</p>
                    <a href="aboutus.php" class="service-button">Discover</a>
                </div>
                <div class="service-item">
                    <img src="hpi6.jpg" alt="Dried Flowers">
                    <h3>An Indian Classic</h3>
                    <p>We craft products keeping the consumer in mind.</p>
                    <a href="index.php" class="service-button">Discover</a>
                </div>
                <div class="service-item">
                    <img src="hpi8.jpg" alt="Preserved Bouquets">
                    <h3>Wholesome Bags</h3>
                    <p>Classic Prints for Bags</p>
                    <a href="index.php" class="service-button">Discover</a>
                </div>
            </div>
        </div>
    </section>-->
</body>
</html>
