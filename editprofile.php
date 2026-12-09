<?php include 'header.php'; 
include 'connection.php'; ?>
<?php include 'sidebar.php'; ?>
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
.containered{
    width: 70%;
    margin-left: 320px;
    margin-top: -600px;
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
.containersmall {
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
            width: 320px;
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
    <?php

$old_email = $_SESSION['email'];

$sql = "SELECT * FROM user_master_table WHERE user_email_id ='$old_email'";
$data = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($data);   

?>

    <section class="containered">
        <main class="content">
            <section class="about">
                <div class="containersmall">
                    <div class="image-section">
                        <img src="Henal5.jpg" alt="Bag 1">
                    </div>
                    <div class="form-section">
                        <form action="editprofile.php" method="post">
                            <h2>Edit Your Profile</h2>
                            <input type="text" id="fname" name="fname"  value="<?php echo $row['user_fname']; ?>" required/>
                            <input type="text" id="lname" name="lname" value="<?php echo $row['user_lname']; ?>" required/>
                            <label>Gender:</label>
                            <div class="radio-group">
                                <input type="radio" name="gender" value="Female" required/><label>Female</label>
                                <input type="radio" name="gender" value="Male" required/><label>Male</label>
                                <input type="radio" name="gender" value="Other" required/><label>Other</label>
                            </div>
                            <input type="text" id="phone" name="phone" value="<?php echo $row['user_phone_no']; ?>" required/>
                            <input type="text" id="address" name="address" value="<?php echo $row['user_address']; ?>" required/>
                            <input type="submit" class="btn" name="editup" value="Save Changes">
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </section>
    <?php include 'footer.php'; ?>
</body>
</html>

<?php
   

if(isset($_POST["editup"])){
    $fn = $_POST["fname"];
    $ln = $_POST["lname"];
    $g = $_POST["gender"];
    $p = $_POST["phone"];
    $adrs = $_POST["address"];

    $sql1 = "UPDATE user_master_table SET  user_fname='$fn', user_lname='$ln', user_gender='$g', user_phone_no='$p', user_address='$adrs' WHERE user_email_id='$old_email'";
    $data = mysqli_query($conn,$sql1);
    if ($data) {
        ?>
        <script>
            alert("Updated Successfully!");
            window.open("http://localhost/final%20sd_P/editprofile.php","_self");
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

