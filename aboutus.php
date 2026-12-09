<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        body {
    font-family: Arial, sans-serif; /* Background color of the section */
    margin: 0;
    background-color: #CFB8A8;
}

.product-section {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 50px;
    background-color: #cb896d; /* Background color of the section */
    width: 50%;
    margin-left: 330px;
}

.product-image img {
    max-width: 100%; /* White border around the image */
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    height: 200px;
}

.product-text {
    max-width: 500px;
    margin-left: 50px;
    color: #333;
}

.product-text p {
    font-size: 18px;
    line-height: 1.6;
    color: #3a3a3a;
}

.product-text .highlight {
    color: #f2d674; /* Highlight color */
}

.product-text h2 {
    margin-top: 20px;
    font-size: 24px;
    color: #333;
    font-weight: bold;
}
.contact-section {
    text-align: center;
    padding: 50px 20px;
    background-color: #f9f9f9;
    width: 54%;
    margin-left: 330px;
    height: 200px;
}

.icon-container {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-bottom: 30px;
}

.icon {
    text-align: center;
}

.icon img {
    width: 100px;
    height: 100px;
    margin-bottom: 10px;
}

.contact-info {
    font-size: 16px;
    color: #555;
}

    </style>
</head>
<body>
    <?php include 'header.php'; ?><br><br><br>
    <section class="product-section">
        <div class="product-image">
            <img src="Henal7.jpg" alt="Bag">
        </div>
        <div class="product-text">
            <p>We have truly come to believe that if you create something from your core, something undiluted, something inspiring, it is bound to find the <span class="highlight">right audience</span>.</p>
            <h2>Ethics Meets Elegance</h2>
        </div>
    </section><br><br>
    <section class="product-section">
        <div class="product-image">
            <img src="Henal8.jpg" alt="Bag">
        </div>
        <div class="product-text">
            <p>We craft products keeping 
                the consumer in mind, and the utility they demand. We take our customers’ feedback seriously 
                and work to keep making <span class="text-primary">products.</span>.</p>
            <h2>Proud but Humble.</h2>
        </div>
    </section><br><br>
    <section class="contact-section">
        <div class="icon-container">
            <div class="icon">
                <img src="bicon9.svg" alt="Money Bag Icon">
            </div>
            <div class="icon">
                <img src="bicon10.svg" alt="Heart Hand Icon">
            </div>
            <div class="icon">
                <img src="bicon11.svg" alt="Stressed Person Icon">
            </div>
        </div>
        <div class="contact-info">
            <h2 style="text-align: center;">Get In Touch</h2>
            <p>Email - patelheta867@gmail.com - best for all order and product-related queries. We typically take 24 to 48 working hours to respond to any query. Thank you for being patient with us. Timing - 11 AM to 4 PM</p>
        </div>
    </section><br><br><br>
    <?php include 'footer.php'; ?>
</body>
</html>
