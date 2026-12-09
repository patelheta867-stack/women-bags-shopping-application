<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Womens Bags</title>
    <style>

h1 {
    margin-top: 0;
}

.password-form {
    width: 50%;
    margin-left: 460px;
    margin-top: -680px;
    height: 20%;
}

fieldset {
    border: 1px solid #e6e6e6;
    padding: 20px;
    border-radius: 5px;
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
input[type="file"]{
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}


input[type="number"]{
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
.catpro{
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
button:hover {
    background-color: #0056b3;
}
#catebtn {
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
        <form class="password-form" action="adproduct.php" method="POST" enctype="multipart/form-data">
            <fieldset>
                <div><h2>Add Products</h2></div><hr><br>
                <div class="form-group">
                    <label for="pronam">Product Name</label>
                    <input type="text" id="proname" name="proname">
                </div>
                <div class="form-group">
                    <label>Product Category</label>
                    <select name="caty"class="catpro" style="width:140px; height: 35px;">
                        <?php include 'connection.php';
                        $category = mysqli_query($conn, "SELECT * FROM category_table WHERE is_deleted=0");

                        while($c = mysqli_fetch_array($category)){

                        ?>
                        <option value="<?php echo $c['category_id']; ?>"><?php echo $c['category_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="proprice">Product Price</label>
                    <input type="number" min="40" max="10000" id="proprice" name="proprice">

                </div>
                <div class="form-group">
                    <label for="productq">Product Quantity</label>
                    <input type="number" min="1" max="100" id="productq" name="productq">
                </div>
                <div class="form-group">
                    <label for="image1">Image One</label>
                    <input type="file" accept=".jpg, .png" id="image1" name="image1" required/>
                </div>
                <div class="form-group">
                    <label for="image2">Image Two</label>
                    <input type="file" accept=".jpg, .png" id="image2" name="image2" />
                </div>
                <div class="form-group" id="catebtn">
                    <input type="submit" name="addp" class="catview" value="Add Product">
                    <a href="adprovw.php"><input type="button" name="" class="catview" value="View Products"></a>
                </div>
            </fieldset>
        </form>
</body>
</html>
<?php 
include 'connection.php'; 
error_reporting(0);


if (isset($_POST["addp"])) {
    $proname = $_POST["proname"];
    $caty = $_POST["caty"];
    $proprice = $_POST["proprice"];
    $productq = $_POST["productq"];

    $image1 = isset($_FILES['image1']['name']) ? $_FILES['image1']['name'] : '';
    $image_temp1 = isset($_FILES['image1']['tmp_name']) ? $_FILES['image1']['tmp_name'] : '';
    $image2 = isset($_FILES['image2']['name']) ? $_FILES['image2']['name'] : '';
    $image_temp2 = isset($_FILES['image2']['tmp_name']) ? $_FILES['image2']['tmp_name'] : '';

    $folder = 'images/';

    if ($image1 && $image_temp1) {
        $folder_image1 = $folder . $image1;
        move_uploaded_file($image_temp1, $folder_image1);
    } else {
        $folder_image1 = ''; // Handle the case where image1 is not provided
    }

    if ($image2 && $image_temp2) {
        $folder_image2 = $folder . $image2;
        move_uploaded_file($image_temp2, $folder_image2);
    } else {
        $folder_image2 = ''; // Handle the case where image2 is not provided
    }

    // Check if the product name already exists in the database
    $checkProductQuery = "SELECT * FROM product_table WHERE product_name='$proname'";
    $productExists = mysqli_query($conn, $checkProductQuery);
    
    if (mysqli_num_rows($productExists) > 0) {
        echo "<script>
                alert('Product already available. Change the name.');
                window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
              </script>";
    } elseif ($proname == "" || $proname == null) {
        echo "<script>
                alert('Please Provide name to Product!');
                window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
              </script>";
    } elseif ($caty == "" || $caty == null) {
        echo "<script>
                alert('Please select Category to Product!');
                window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
              </script>";
    } elseif ($proprice == "" || $proprice == null) {
        echo "<script>
                alert('Please Provide price to Product!');
                window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
              </script>";
    } elseif ($productq == "" || $productq == null) {
        echo "<script>
                alert('Please Provide quantity to Product!');
                window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
              </script>";
    } elseif ($image1 == "" || $image1 == null) {
        echo "<script>
                alert('Please Provide Image to Product!');
                window.open('http://localhost/adminfinal/adproduct.php', '_self');
              </script>";
    } else {
        $query = "INSERT INTO product_table (category_id, product_name, product_price, product_quantity, image1, image2)
                  VALUES ('$caty', '$proname', '$proprice', '$productq', '$folder_image1', '$folder_image2')";

        if ($conn->query($query) === TRUE) {
            echo "<script>
                    alert('Product Added Successfully!');
                    window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
                  </script>";
        } else {
            echo "<script>
                    alert('Product not Added Successfully!');
                    window.open('http://localhost/henalweb/adminfinal/adproduct.php', '_self');
                  </script>";
        }
    }
}

?>