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
    }
        header {
    background-color: #AF7857;
    color: #F9F3EC;
    height: 105px;
    width: 100%;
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

.semihead ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    font-size: 20px;
}

.semihead ul li {
    margin: 0 15px;
}

.semihead ul li a {
    text-decoration: none;
    color: #fff;
    font-size: 16px;
}

.cart {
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
        .container {
    display: flex;
    height: 100vh;
    height: 620px;
}


.container {
    display: flex;
    height: 620px;
    padding-top: 8px;
}

.sidebar {
    width: 250px;
    background-color: #333;
    color: white;
    padding: 20px;
    box-sizing: border-box;
    height: 600px;
}

.sidebar .profile {
    text-align: center;
    margin-bottom: 20px;
}

.sidebar .profile img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 10px;
}

.sidebar .profile h2 {
    margin: 0;
}

.sidebar-nav ul {
    list-style: none;
    padding: 10px;
    display: block;
    margin: 20px 0;
}

.sidebar-nav ul li {
    margin: 20px 0;
}

.sidebar-nav ul li a {
    color: white;
    text-decoration: none;
    font-size: 18px;
}
    </style>
</head>
<body>
<header>
    <div class="top-bar">
    <ul>
    <li class="dropdown"><a href="#">My Account</a>
    </ul>
    </div>
        <div class="main-header">
            <div class="logo"><img src="flogo.jpg" alt="flo"></div>
            <nav class="semihead">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="category.php">shop</a></li>
                    <li class="dropdown"><a href="#">About</a>
                    <div class="dropdown-content">
                    <a href="aboutus.php">Why Henal Bags</a>
                    <a href="faq.php">FAQs</a>
                    <a href="policy.php">Policy</a>
                    </li>
                </ul>
            </nav>
            <div class="cart">
                <span><a href="http://localhost/final%20sd_P/cart.php" style="text-decoration: none;  color: #fff; background-color: #AF7857; font-size: 28px;">Cart</a></span>
            </div>
        </div>
    </header><br>
<section class="container">
        <?php session_start(); ?>
        <aside class="sidebar">
            <div class="profile">
                <img src="proimg.jpg" alt="Profile Picture">
                <h2><?php  echo $_SESSION['fname']." ".$_SESSION['lname']; ?></h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="profile.php">Home</a></li>
                    <li><a href="cpawd.php">Change Password</a></li>
                    <li><a href="editprofile.php">Edit Profile</a></li>
                    <li><a href="orderhis.php">Order History</a></li>
                    <li><a href="logout.php">Log Out</a></li>
                </ul>
            </nav>
        </aside>
        <?php include 'userprofil.php'; ?>
    </section>
    <?php include 'footer.php'; ?>
</body>
</html>