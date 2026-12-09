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
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            justify-content: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 30%;
        }

        h1 {
            margin-top: 0;
        }

        .password-form {
            width: 50%;
            margin-left: 460px;
            margin-top: -620px;
        }

        fieldset {
            border: 1px solid #e6e6e6;
            padding: 20px;
            border-radius: 5px;
            width: 100%;
        }

        legend {
            font-size: 18px;
            padding: 0 10px;
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #BD784F;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .catebtn {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .catview {
            background-color: #a0522d;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 3px;
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <?php 
    include 'navbar.php';  // Missing semicolon added here

    include 'connection.php';

    // Fetch the category data
    $cid = $_GET['catid'];
    $query = "SELECT * FROM category_table WHERE category_id='$cid'"; // Example category_id, replace as needed
    $data = mysqli_query($conn, $query);
    $row = mysqli_fetch_array($data);
    ?>

    <form class="password-form" action="" method="POST">
        <fieldset>
            <div><h1>Update Product Category</h1></div><hr><br>
            <div class="form-group">
                <label for="pronam">Category Name</label>
                <input type="text" id="addcn" name="newcatn" value="<?php echo $row['category_name']; ?>">
            </div>
            <div class="form-group">
                <input type="hidden" name="catid" value="<?php echo $row['category_id']; ?>">
                <input type="submit" name="addc" class="addpro" value="Update Product Category">
            </div>
        </fieldset>
        <div class="catebtn">
            <a href="adcatevw.php"><input type="button" name="" class="catview" value="View Category"></a>
            <a href="adindex.php"><input type="button" name="" class="catview" value="back"></a>
        </div>
    </form><br>
</body>
</html>

<?php

if (isset($_POST['addc'])) {
    $catid = $_POST["catid"];
    $newcatn = $_POST["newcatn"];

    $query = "UPDATE category_table SET category_name='$newcatn' WHERE category_id='$catid'";
    
    if ($conn->query($query) === TRUE) {
        echo "<script>alert('Record Updated')</script>";
        header('location:adcatevw.php');
    } else {
        echo "<script>alert('Record not Updated! Please Check Category Id Correct:')</script>";
    }
}
?>
