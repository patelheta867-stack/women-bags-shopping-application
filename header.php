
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
.search-container {
            position: relative;
            margin-left: 140px;
        }

        .search-input {
            padding: 10px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ccc;
            width: 120px;
        }

        .search-results {
            position: absolute;
            background-color: white;
            width: 120px;
            max-height: 200px;
        }

        .search-results p {
            margin: 0;
            padding: 10px;
            cursor: pointer;
        }

        .search-results p:hover {
            background-color: #f0f0f0;
        }
</style>
</head>
<body>
<header>
        <div class="top-bar">
        <?php 
        include 'connection.php';
        error_reporting(0);
        session_start();
          if(isset($_SESSION['email'])){     
            ?>
                <ul>
                <li class="dropdown"><a href="#">My Account</a>
                    <div class="dropdown-content">
                    <a href="profile.php">My Profile</a>
                    <a href="cpawd.php">Change Password</a>
                    <a href="logout.php">Logout</a><br>
                </ul>
          <?php
          }
          else{?>
          <a href="login.php">Login</a>
          <a href="register.php">Create an Account</a><br><br>
          
          <?php
          }
          ?>
            
            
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
            <!--<div class="search-container">
            <input type="text" class="search-input" id="search" placeholder="Search for bags...">
            <div class="search-results" id="results"></div>
        </div>-->
            
            <div class="cart">
                <span><a href="http://localhost/henalweb/final%20sd_P/cart.php" style="text-decoration: none;  color: #fff; background-color: #AF7857; font-size: 28px;">Cart</a></span>
            </div>
        </div>
    </header>
    <script>
    $(document).ready(function(){
        $("#search").keyup(function(){
            let query = $(this).val();
            if (query !== "") {
                $.ajax({
                    url: "search.php",
                    method: "POST",
                    data: {query: query},
                    success: function(data) {
                        $("#results").html(data);
                    }
                });
            } else {
                $("#results").html("");
            }
        });

        $(document).on('click', '.search-result-item', function(){
            let text = $(this).text();
            $("#search").val(text);
            $("#results").html("");
        });
    });
</script>
    </body>
</html>
