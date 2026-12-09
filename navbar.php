
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Womens Bags</title>
    <style>
        body, html {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    display: flex;
    flex-direction: column;
}
.container {
    display: flex;
    width: 78%;
    margin-top: -680px;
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
   .header {
    background-color: #333;
    color: white;
    padding: 10px 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

.header-container {
    width: 100%;
    display: flex;
    justify-content: flex-end;
    padding: 0 20px;
}

.header-right {
    position: relative;
}

.dropbtn {
    background-color: #333;
    color: white;
    padding: 10px;
    font-size: 16px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
}

.user-image {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    margin-right: 10px;
}

.arrow.down {
    border: solid white;
    border-width: 0 3px 3px 0;
    display: inline-block;
    padding: 3px;
    margin-left: 10px;
    transform: rotate(45deg);
}

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background-color: #333;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {
    background-color: #575757;
}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown:hover .dropbtn {
    background-color: #575757;
}


.sidebar {
    width: 250px;
    background-color: #333;
    color: white;
    padding-left: 20px;
    box-sizing: border-box;
    height: 100vh;
    margin-right: 1200px;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar ul {
    list-style-type: none;
    padding: 0;
}

.sidebar ul li {
    margin: 15px 0;
}

.sidebar ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
    display: block;
    padding: 10px;
    border-radius: 4px;
}

.sidebar ul li a:hover {
    background-color: #575757;
}

    </style>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="header-right">
                <div class="dropdown">
                    <button class="dropbtn">
                        <img src="path_to_image.jpg" alt="User" class="user-image">
                        <span>Account</span>
                        <i class="arrow down"></i>
                    </button>
                    <div class="dropdown-content">
                        <a href="#">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
        <nav class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="adindex.php">Dashboard</a></li>
                <li><a href="adproduct.php">Manage Products</a></li>
                <li><a href="adcustomers.php">Customers</a></li>
                <li><a href="adoffers.php">Offers</a></li>
                <li><a href="adpayment.php">Payment</a></li>
                <li><a href="adcategory.php">Category</a></li>
                <li><a href="adorders.php">Orders</a></li>
                <li><a href="reports.php">Reports</a></li>
            </ul>
        </nav>
</body>
</html>