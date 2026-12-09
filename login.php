<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style> body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    background-color: #f5f5f5;
}

.container {
    display: flex;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.image-section {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background-color: #eaeaea;
}

.image-section img {
    width: 100%;
    border-radius: 10px;
}

.form-section {
    flex: 1;
    padding: 40px;
}

form {
    display: flex;
    flex-direction: column;
}

form h2 {
    margin-bottom: 20px;
}

form input, form button {
    margin-bottom: 10px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form button {
    background-color: #8b4513;
    color: #fff;
    border: none;
    cursor: pointer;
}

form button:hover {
    background-color: #704214;
}

form p {
    margin-top: 10px;
}

form a {
    color: #8b4513;
    text-decoration: none;
}

form a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <img src="Henal1.jpg" alt="Bag">
        </div>
        <div class="form-section">
            <form action="login.php" method="post">
                <h2>Sign In</h2>
                <input type="email" id="eml" name="eml"placeholder="Your Email" required/>
                <input type="password" id="psd" name="psd" placeholder="Your Password" required/>
                <input type="submit" style="background-color: #AF7857;" href="index.html" name="logup" class="log" placeholder="Log In">
                <p style="color: #393f81;">Don't have an account? <a href="register.php">Register here</a></p>
            </form>
        </div>
    </div>
</body>
</html>
<?php
error_reporting(0);
include("connection.php");
session_start();

if(isset($_POST["logup"])){
  $eml = $_POST["eml"];
  $psd = $_POST["psd"];

  $query = "SELECT * FROM user_master_table WHERE user_email_id='$eml' && user_password='$psd'";
    $data = mysqli_query($conn,$query);
    $total = mysqli_num_rows($data);
    
    if(mysqli_num_rows($data))
    {
      while($row = mysqli_fetch_array($data)){
        //echo $row['user_fname'];
        //echo $row['user_lname'];
        $_SESSION['email'] = $row['user_email_id'];
         $_SESSION['fname'] = $row['user_fname'];
         $_SESSION['lname'] = $row['user_lname'];
         $_SESSION['address'] = $row['user_address'];
         $_SESSION['phone'] = $row['user_phone_no'];
         $_SESSION['userid'] = $row['user_id'];

      }
      
?>

       <script>alert('Login Successfully')</script>
       <?php
    header('location:index.php');
    }
    else{
        echo "<script>alert('Login Not Successfull')</script>";
    }
    
    if (isset($_SESSION['userid'])) {
        $userid = $_SESSION['userid'];
    
        // Query to select the cart ID for the given user ID
        $cq = "SELECT * FROM cart_table WHERE user_id='$userid'";
        $cd = mysqli_query($conn, $cq);
    
        if (mysqli_num_rows($cd) > 0) {
            while ($r = mysqli_fetch_array($cd)) {
                $_SESSION['cartid'] = $r['cart_id'];
            }
        } else {
            echo "No cart found for the user.";
        }
    } else {
       // echo "User ID not set in session.";
    }

    $cartid=$_SESSION['cartid'];

    if (isset($_SESSION['userid'])) {
        $userid = $_SESSION['userid'];
    
        // Query to select the cart ID for the given user ID
        $citeq = "SELECT * FROM cart_item_table WHERE cart_id='$cartid'";
        $citd = mysqli_query($conn, $citeq);
    
        if (mysqli_num_rows($citd) > 0) {
            while ($ro = mysqli_fetch_array($citd)) {
                $_SESSION['cart_item_id'] = $ro['cart_item_id'];
            }
        } else {
            echo "No cart found for the user.";
        }
    } else {
       // echo "User ID not set in session.";
    }

}
?>