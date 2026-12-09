<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
.content {
    flex: 1;
    padding: 50px;
    box-sizing: border-box;
    background-color: #f9f9f9;
}

.about {
    background-color: white;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 650px;
    margin-left: 200px;
}

.about ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.about ul li {
    margin: 10px 0;
}
.form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #eaeaea;
            width: 600px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        
        .sapwd {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #AF7857;
            color: white;
            border: none;
            border-radius: 3px;
            font-size: 16px;
            cursor: pointer;
        }
        
        .sapwd:hover {
            background-color: #bd8460;
}
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <?php
include 'connection.php';

$old_email = $_SESSION['email'];

$sql = "SELECT * FROM user_master_table WHERE user_email_id ='$old_email'";
$data = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($data);   

?>
    <section class="container">
    <?php include 'sidebar.php'; ?>
    <main class="content">
            <section class="about">
            <h1>Change Password</h1>
            <div class="form-container">
                <form action="cpawd.php" method="post">
                <div class="form-group">
                    <label for="current-password">Current Password</label>
                    <input type="text" id="current-password" name="current-password" required>
                </div>
                <div class="form-group">
                    <label for="new-password">New Password</label>
                    <input type="password" id="new-password" name="new-password" required>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                </div>
                <input type="submit" class="sapwd" value="Save Changes" name="savec">
                </form>
            </div>
            </section>
        </main>
</section>
<?php include 'footer.php'; ?>
</body>
</html>

<?php
$oldp ="";
$newp ="";
$cnp ="";
   
if(isset($_POST["savec"])){
    $od = $_POST["current-password"];
    $np = $_POST["new-password"];
    $cp = $_POST["confirm-password"];

    if($od!=$row['user_password']){
        ?>
        <script>
            alert("Current Password Dosen't Match!");
            window.open("http://localhost/final%20sd_P/cpawd.php","_self")
        </script>
        <?php
    }
    elseif ($np=="" && $np==null && $od=="" && $od==null && $cp=="" && $cp==null) {
        ?>
        <script>
            alert("Please Provide Old Password!");
            window.open("http://localhost/final%20sd_P/cpawd.php","_self")
            </script>
        <?php
    }
    elseif ($np != $cp) {
        ?>
        <script>
            alert("New Password and Confirm Password Doesn't Match!");
            window.open("http://localhost/final%20sd_P/cpawd.php","_self")
            </script>
        <?php
    } elseif ($od == $cp ) {
        ?>
        <script>
            alert("Current Password and New Password Cann't be Same!");
            window.open("http://localhost/final%20sd_P/cpawd.php","_self")
            </script>
        <?php
    }
    else {
    $sql1 = "UPDATE user_master_table SET  user_password='$cp' WHERE user_email_id='$old_email'";
    $data = mysqli_query($conn,$sql1);
    }
    if ($data) {
        ?>
        <script>
            alert("Updated Successfully!");
            </script>
        <?php
    } 
    else {
        ?>
        <script>
            alert("There is an error!!");
        </script>
        <?php
    }
}
?>
