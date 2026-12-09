<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: #f0f0f0;
}

.login-container {
    display: flex;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    max-width: 900px;
    width: 100%;
}

.login-form {
    flex: 1;
    padding: 40px;
}

.login-form h1 {
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: bold;
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 5px;
    color: #333;
}

.input-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.remember-me {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.remember-me input {
    margin-right: 10px;
}

.forgot-password {
    display: block;
    margin-bottom: 20px;
    color: #007BFF;
    text-decoration: none;
}

.forgot-password:hover {
    text-decoration: underline;
}

input[type="submit"] {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: #CF9F81;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background-color: #D8B29A;
}


.login-image {
    flex: 1;
    background: url('path/to/your/image.jpg') no-repeat center center/cover;
}

        </style>
</head>
<body>
    <section class="login-container">
        <div class="login-form">
            <h1>Admin Log in</h1>
            <form action="#" method="POST"style="width: 350px;">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <input type="submit" name="adlo" value="Log In">
            </form>
        </div>
        <div class="login-image">
            <img src="adp1.jpg" alt="Login Image">
        </div>
    </section>
</body>
</html>
<?php
include("connection.php");

if (isset($_POST["adlo"])) {
    $eml = $_POST["email"];
    $psd = $_POST["password"];
  
    // Check if the user exists with the given email
    $query = "SELECT * FROM user_master_table WHERE user_email_id='$eml'";
    $data = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($data);

    if ($user) {
        if ($user['user_type_id'] != 2) {
            echo "<script>
                    alert('You are not Admin. Only Admin can access.');
                    window.open('http://localhost/henalweb/adminfinal/adlogin.php', '_self');
                  </script>";
        } elseif ($user['user_password'] !== $psd) {
            echo "<script>
                    alert('Password invalid');
                    window.open('http://localhost/henalweb/adminfinal/adlogin.php', '_self');
                  </script>";
        } else {
            echo "<script>
                    alert('Login Successful');
                    window.open('http://localhost/henalweb/adminfinal/adindex.php', '_self');
                  </script>";
        }
    } else {
        echo "<script>
                alert('Login Not Successful');
                window.open('http://localhost/henalweb/adminfinal/adlogin.php', '_self');
              </script>";
    }
}
?>