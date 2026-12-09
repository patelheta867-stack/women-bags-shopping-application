<?php 
include 'header.php';
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
.content {
    flex: 1;
    padding: 20px;
    box-sizing: border-box;
    background-color: #f9f9f9;
}

.order-history {
    max-width: 950px;
    margin: auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    max-height: 500px; /* Set a fixed height */
    overflow-y: scroll; 
}
.order-summary { margin-bottom: 20px; }
        .order-details, .order-info, .order-items, .order-item { margin: 10px 0; }
        .order-item { border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .price { color: green; }
        .delivered { color: blue; }

.order-history h1 {
    margin-bottom: 10px;
    text-align: center;
}

.order-history p {
    color: #666;
    margin-bottom: 20px;
    text-align: center;
}

.order-summary {
    border-bottom: 1px solid #ddd;
    padding-bottom: 10px;
    padding-top: 10px;
    margin-bottom: 20px;
}

.order-details,
.order-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.order-info span,
.order-info button {
    margin-right: 10px;
}

.order-info button {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 5px 10px;
    border-radius: 4px;
    cursor: pointer;
}

.order-info button:hover {
    background-color: #0056b3;
}

.order-items .order-item {
    display: flex;
    border-bottom: 1px solid #ddd;
    padding: 10px 0;
}

.order-items .order-item:last-child {
    border-bottom: none;
}

.order-item img {
    max-width: 100px;
    margin-right: 20px;
    max-height: 60px;
}

.item-details {
    flex-grow: 1;
}

.item-details h2 {
    margin: 0 0 10px;
}

.item-details p {
    margin: 0 0 10px;
    color: #666;
}

.price {
    display: block;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}

.item-status {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.item-status .delivered {
    color: green;
    font-weight: bold;
}

.item-status a {
    color: #007bff;
    text-decoration: none;
    margin-left: 10px;
}

.item-status a:hover {
    text-decoration: underline;
}
.price{
    display: space-between;
    color: #CA9675;
}
    </style>
</head>
<body>
<section class="container">
<?php include 'sidebar.php'; ?>
<main class="content">
    <section class="order-history">
        <h1>Order history</h1>
        <p>Check the status of your orders.</p><hr>
        <?php

        if (isset($_SESSION['userid'])) {
            $userid = $_SESSION['userid'];

                $orderhist = "SELECT ordt.order_id, ordt.order_date, ordt.user_id, 
                ordt.total_amt, pt.payment_date, pt.payment_method, pt.payment_status,pt.order_status
                FROM order_table ordt
                JOIN payment_table pt ON ordt.order_id = pt.order_id
                WHERE ordt.user_id='$userid' ORDER BY ordt.order_date DESC";
                $dispor = mysqli_query($conn,$orderhist);
                if (!$dispor) {
                    die('Query Error: ' . mysqli_error($conn));
                }
        
                $total = mysqli_num_rows($dispor);
                if ($total > 0){
                    while ($ordetil = mysqli_fetch_array($dispor)) {
                        $orderdt = $ordetil['order_date'];
                        $ordidno = $ordetil['order_id'];
                        $paymt = $ordetil['payment_method'];
                        $ordeid = $ordetil['order_id'];
                        $ordstat = $ordetil['order_status'];
                        $paystat = $ordetil['payment_status'];
                        $totamt = $ordetil['total_amt'];
            ?>
            <div class="order-summary">
                <div class="order-details">
                    <span>Order ID No.</span>
                    <span>Date placed</span>
                    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total amount</span>
                    <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Order Status</span>
                    <span>Payment Status</span>
                </div>
                <div class="order-info">
                    <span><?php echo $ordidno; ?></span>
                    <span><?php echo $orderdt; ?></span>
                    <span><?php echo $totamt; ?></span>
                    <span class="delivered"><?php echo $ordstat; ?></span>
                    <span class="delivered"><?php echo $paystat; ?></span>
                </div>
            </div>
            <?php
                $ordprdis = "SELECT ordit.order_item_id, ordit.order_id, ordit.product_id, ordit.quantity, 
                ordit.price, (ordit.quantity * ordit.price) AS total_price, pro.product_id, pro.product_price, pro.image1, pro.product_name
                FROM order_item_table ordit
                JOIN product_table pro ON ordit.product_id = pro.product_id
                WHERE ordit.order_id='$ordidno'";
                $disprdata = mysqli_query($conn,$ordprdis);
                $tl = mysqli_num_rows($disprdata);
                if ($total > 0){
                    while ($orditm = mysqli_fetch_array($disprdata)) {
            ?>
            <div class="order-items">
                <div class="order-item">
                    <img src="..//adminfinal/<?php echo $orditm['image1']; ?>" alt="Micro Backpack">
                    <div class="item-details">
                        <h2><?php echo $orditm['product_name']; ?></h2>
                        <div class="price">
                            <span>Quantity : <?php echo $orditm['quantity']; ?></span>
                            <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Amount : <?php echo $orditm['total_price']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                            }
                        }

                    }
                }

                ?>
                <hr>
                <?php
        }
        ?>
    </section>
</main>
</section>
<?php include 'footer.php'; ?>
</body>
</html>
