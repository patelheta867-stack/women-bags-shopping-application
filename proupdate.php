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
    margin-top: -670px;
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
    <?php include 'navbar.php';
    include 'connection.php';
    $p_id = $_GET['proid'];
    $sql = "SELECT * FROM product_table WHERE product_id='$p_id'";
    $data = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($data);
    
    ?>
        <form class="password-form" action="" method="POST" enctype="multipart/form-data">
            <fieldset>
                <div><h2>Update Products</h2></div><hr>
                <div class="form-group">
                    <label for="pronam">Product Name</label>
                    <input type="text" id="proname" name="proname" value="<?php echo $row['product_name']; ?>">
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
                    <input type="number" min="50" max="10000" id="proprice" name="proprice" value="<?php echo $row['product_price']; ?>">

                </div>
                <div class="form-group">
                    <label for="productq">Product Quantity</label>
                    <input type="number" min="1" max="100" id="productq" name="productq" value="<?php echo $row['product_quantity']; ?>">
                </div>
                <div class="form-group">
                    <label for="image1">Image One</label>
                    <input type="file" accept=".jpg, .png" id="image1" name="image1" required/ >
                </div>
                <div class="form-group">
                    <label for="image2">Image Two</label>
                    <input type="file" accept=".jpg, .png" id="image2" name="image2" />
                </div>
                <div class="form-group" id="catebtn">
                    <input type="submit" name="submit" class="catview" value="Update Product">
                    <a href="adprovw.php"><input type="button" name="" class="catview" value="View Products"></a>
                </div>
            </fieldset>
        </form>
</body>
</html>
<?php
include 'connection.php';
$p_id = $_GET['proid'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $proname = $_POST['proname'];
    $caty = $_POST['caty'];
    $proprice = $_POST['proprice'];
    $productq = $_POST['productq'];

    $image1 = isset($_FILES['image1']['name']) ? $_FILES['image1']['name'] : '';
    $image_temp1 = isset($_FILES['image1']['tmp_name']) ? $_FILES['image1']['tmp_name'] : '';
    $image2 = isset($_FILES['image2']['name']) ? $_FILES['image2']['name'] : '';
    $image_temp2 = isset($_FILES['image2']['tmp_name']) ? $_FILES['image2']['tmp_name'] : '';

    $folder = 'images/';

    $folder_image1 = $folder . $image1;
    $folder_image2 = $folder . $image2;

    // Move uploaded files to the folder
    if ($image_temp1) {
        move_uploaded_file($image_temp1, $folder_image1);
    }
    if ($image_temp2) {
        move_uploaded_file($image_temp2, $folder_image2);
    }

    // Construct the SQL update query
    $query = "UPDATE product_table 
              SET category_id = '$caty', 
                  product_name = '$proname', 
                  product_price = '$proprice', 
                  product_quantity = '$productq', 
                  image1 = '$folder_image1', 
                  image2 = '$folder_image2' 
              WHERE product_id = '$p_id'";
    $data1 = mysqli_query($conn,$query);

    if ($data1) {
        echo "<script>
                alert('Product Updated Successfully!');
                window.open('http://localhost/henalweb/adminfinal/adprovw.php', '_self');
              </script>";
    } else {
        echo "<script>
                alert('Product Not Updated Successfully!');
                window.open('http://localhost/henalweb/adminfinal/adprovw.php', '_self');
              </script>";
    }
}
?>
