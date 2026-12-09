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
<?php include 'navbar.php' ?>
        <form class="password-form" action="" method="POST">
            <fieldset>
                <div><h1>Add Products Category</h1></div><hr><br>
                <div class="form-group">
                    <label for="pronam">Category Name</label>
                    <input type="text" id="addcn" name="addcn">
                </div>
                <div class="form-group">
                    <input type="submit" name="addc" class="addpro" value="Add Product Category">
                </div>
            </fieldset>
            <div class="catebtn">
                <a href="adcatevw.php"><input type="button" name="" class="catview" value="View Category"></a>
                <a href="adindex.php"><input type="button" name="" class="catview" value="back"></a>
            </div>
        </form><br>
</body>
</html>
</body>
<?php
include 'connection.php'; 

if (isset($_POST["addc"])) {
    $addcn = $_POST["addcn"];

    // Check if the category name already exists in the database
    $checkCategoryQuery = "SELECT * FROM category_table WHERE category_name='$addcn'";
    $categoryExists = mysqli_query($conn, $checkCategoryQuery);
    
    if (mysqli_num_rows($categoryExists) > 0) {
        echo "<script>
                alert('Category already in the system.');
                window.open('http://localhost/henalweb/adminfinal/adcategory.php', '_self');
              </script>";
    } else {
        $query = "INSERT INTO category_table(category_name) VALUES('$addcn')";
        $data = mysqli_query($conn, $query);
        
        if ($data) {
            echo "<script>
                    alert('Product Category Added');
                    window.open('http://localhost/henalweb/adminfinal/adcategory.php', '_self');
                  </script>";
        } else {
            echo "<script>
                    alert('Product Category Not Added');
                    window.open('http://localhost/henalweb/adminfinal/adcategory.php', '_self');
                  </script>";
        }
    }
}

?>