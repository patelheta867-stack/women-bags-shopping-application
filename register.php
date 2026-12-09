<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        body {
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
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-color: #eaeaea;
        }

        .image-section img {
            width: 200px;
            margin-bottom: 10px;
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

        form .radio-group {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        form .radio-group input {
            margin-right: 5px;
        }

        form .radio-group label {
            margin-right: 15px;
        }

        form .btn {
            background-color: #8b4513;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        form .btn:hover {
            background-color: #704214;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="image-section">
            <img src="Henal2.jpg" alt="Bag 1">
        </div>
        <div class="form-section">
            <form action="" method="post">
                <h2>SIGN UP</h2>
                <input type="text" id="fname" name="fname" placeholder="Your First Name" required/>
                <input type="text" id="lname" name="lname" placeholder="Your Last Name" required/>
                <label>Gender:</label>
                <div class="radio-group">
                    <input type="radio" name="gender" value="Female" required/><label>Female</label>
                    <input type="radio" name="gender" value="Male" required/><label>Male</label>
                    <input type="radio" name="gender" value="Other" required/><label>Other</label>
                </div>
                <input type="password" id="pwd" name="pwd" placeholder="Create Password" required/>
                <input type="email" id="email" name="email" placeholder="Your Email ID" required/>
                <input type="text" id="phone" name="phone" placeholder="Your Phone Number" required/>
                <input type="text" id="address" name="address" placeholder="Your Address" required/>
                <input type="submit" class="btn" name="register" value="Register">
            </form>
        </div>
    </div>
</body>
</html>

<?php
include("connection.php");
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if(isset($_POST["register"])){

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = 'hetpatelhigh01@gmail.com';
    $mail->Password = 'tsbx wjls igmd ttxy';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = '465';

    $mail->setFrom("hetpatelhigh01@gmail.com");
    $mail->addAddress($_POST['email']);
    $mail->isHTML(true);

    $mail->Subject = "Registration Successful!";
    $mail->Body = "Bringing together the contemporary and the traditional,
                    Henal weaves subtle elegance into your lifestyle.
                    Carry What Matters to You.

                    Thank You For Registration ";

    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $gender = $_POST["gender"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $errors = array();

    // Check if the email already exists
    $check_email_query = "SELECT * FROM user_master_table WHERE user_email_id='$email' LIMIT 1";
    $result = mysqli_query($conn, $check_email_query);
    $user = mysqli_fetch_assoc($result);

    if ($user) { // if user exists
        echo "<script>alert('Email already exists. Please use a different email.')</script>";
    } else {
        // If email does not exist, proceed with registration
        $query = "INSERT INTO user_master_table(user_fname, user_lname, user_gender, user_password, 
        user_email_id, user_phone_no, user_address) VALUES('$fname','$lname','$gender','$pwd',
        '$email','$phone','$address')";
        $data = mysqli_query($conn, $query);

        if ($data) {
            $mail->send();
            echo "<script>alert('Registration Complete')</script>";
            header('location:login.php');
        } else {
            echo "<script>alert('Registration Incomplete')</script>";
        }
    }
}
?>

