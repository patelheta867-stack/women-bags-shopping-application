<?php include 'navbar.php';
    include 'connection.php';
    ?>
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
#offer_details{
    width: 100%;
    height: 80px;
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
    <?php
    $offid = $_GET['offid'];
    $sql = "SELECT * FROM  offer_table WHERE offer_id='$offid'";
    $data = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($data);
    
    ?>
        <form class="password-form" action="" method="POST">
            <fieldset>
                <div><h2>Add Offers on Categorys</h2></div><hr><br>
                <div class="form-group">
                    <label for="offer_type">Offer Type</label>
                    <input type="text" id="offer_type" name="offer_type" value="<?php echo $row['offer_type']; ?>">
                </div>
                <div class="form-group">
                    <label>Product Category</label>
                    <select name="caty"class="catpro" style="width:140px; height: 35px;">
                        <?php include 'connection.php';
                        $category = mysqli_query($conn, "SELECT * FROM category_table");

                        while($c = mysqli_fetch_array($category)){

                        ?>
                        <option value="<?php echo $c['category_id']; ?>"><?php echo $c['category_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="st">Offers details</label>
                    <input type="date" id="st" name="st" value="<?php echo $row['start_date']; ?>">
                </div>
                <div class="form-group">
                    <label for="ed">Offers details</label>
                    <input type="date" id="ed" name="ed" value="<?php echo $row['end_date']; ?>">
                </div>
                <div class="form-group">
                    <label for="offer_details">Offers details</label>
                    <input type="text" id="offer_details" name="offer_details" value="<?php echo $row['offer_details']; ?>">
                </div>
                <div class="form-group" id="catebtn">
                    <input type="submit" name="adofn" class="catview" value="Update Offers">
                    <a href="adoffvw.php"><input type="button" name="" class="catview" value="View Offers"></a>
                </div>
            </fieldset>
        </form>
</body>
</html>
<?php
include 'connection.php';

if(isset($_POST['adofn'])){
    $offer_type = $_POST["offer_type"];
    $caty = $_POST["caty"];
    $st = $_POST["st"];
    $ed = $_POST["ed"];
    $offer_details = $_POST["offer_details"];

    $query = "UPDATE offer_table SET offer_type='$offer_type', category_id='$caty', offer_details='$offer_details', start_date='$st', end_date='$ed' where offer_id='$offid'";
    if($conn->query($query) === TRUE)
        {
            echo "<script>
                alert('offer Updated Successfully!');
                window.open('http://localhost/adminfinal/adoffvw.php', '_self');
              </script>";
            
        }
        else
        {
            echo "<script>alert('Record not Updated! Please Check all details are Correct:')</script>";
        }
}
?>