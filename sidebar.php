<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
     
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
<section class="container">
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
        </section>
</body>