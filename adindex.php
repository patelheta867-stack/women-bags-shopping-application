<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Womens Bags</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
}

.container {
    display: flex;
    width: 78%;
    transform: translateY(20%);
    margin-left: 300px;

}

.sidebar {
    width: 200px;
    background-color: #343a40;
    color: white;
    padding: 20px;
    height: 600px;
}

.sidebar h2 {
    font-size: 18px;
    margin-bottom: 20px;
}

.sidebar ul {
    list-style-type: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 10px;
}

.sidebar ul li a {
    color: white;
    text-decoration: none;
}

.sidebar ul li a:hover {
    text-decoration: underline;
}

.dashboard {
    flex: 1;
    padding: 20px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header h1 {
    margin: 0;
}

.header .account {
    background-color: #343a40;
    color: white;
    padding: 10px;
    border-radius: 5px;
}

.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 20px;
}

.card {
    flex: 1 1 200px;
    padding: 20px;
    border-radius: 5px;
    color: white;
    position: relative;
}

.card h2 {
    margin: 0;
    font-size: 48px;
}

.card p {
    margin: 10px 0;
    font-size: 18px;
}

.card a {
    position: absolute;
    bottom: 20px;
    right: 20px;
    color: white;
    text-decoration: none;
}

.card.blue {
    background-color: #007bff;
}

.card.green {
    background-color: #28a745;
}

.card.orange {
    background-color: #fd7e14;
}

    </style>
</head>
<body>
<?php include 'navbar.php' ?>
    <div class="container">
        <div class="dashboard">
            <div class="cards">
                <div class="card blue">
                    <p>Users</p>
                    <a href="adcustomers.php">Full Detail</a>
                </div>
                <div class="card green">
                    <p>Products</p>
                    <a href="adproduct.php">Full Detail</a>
                </div>
                <div class="card blue">
                    <p>Orders</p>
                    <a href="adorders.php">Full Detail</a>
                </div>
                <div class="card orange">
                    <p>Category</p>
                    <a href="adcategory.php">Full Detail</a>
                </div>
                <div class="card blue">
                    <p>Payment</p>
                    <a href="adpayment.php">Full Detail</a>
                </div>
                <div class="card green">
                    <p>Offers</p>
                    <a href="adoffers.php">Full Detail</a>
                </div>
                <div class="card green">
                    <p>Reports</p>
                    <a href="reports.php">Full Detail</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
