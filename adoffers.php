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
    margin-top: -660px;
    height: 5%;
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
input[type="date"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
#offer_details{
    width: 100%;
    height: 60px;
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
        <form class="password-form" action="" method="POST">
            <fieldset>
                <div><h2>Add Offers on Categorys</h2></div><hr><br>
                <div class="form-group">
                    <label for="offer_type">Offer Type</label>
                    <input type="text" id="offer_type" name="offer_type">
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
                    <input type="date" id="st" name="st">
                </div>
                <div class="form-group">
                    <label for="ed">Offers details</label>
                    <input type="date" id="ed" name="ed">
                </div>
                <div class="form-group">
                    <label for="offer_details">Offers details</label>
                    <input type="text" id="offer_details" name="offer_details">
                </div>
                <div class="form-group" id="catebtn">
                    <input type="submit" name="adof" class="catview" value="Add Offers">
                    <a href="adoffvw.php"><input type="button" name="" class="catview" value="View Offers"></a>
                </div>
            </fieldset>
        </form>
</body>
</html>
<?php
include 'connection.php';

if (isset($_POST["adof"])) {
    $offer_type = $_POST["offer_type"];
    $caty = $_POST["caty"];
    $st = $_POST["st"];
    $ed = $_POST["ed"];
    $offer_details = $_POST["offer_details"];

    $query = "INSERT INTO offer_table (offer_type, category_id, offer_details, start_date, end_date) VALUES('$offer_type','$caty','$offer_details','$st','$ed')";
    if($conn->query($query) === TRUE) {
        ?>
        <script>
            alert("Offers Added Successfully!");
            window.open("http://localhost/adminfinal/adoffers.php","_self")
            </script>
        <?php
    } 
    else {
        ?>
        <script>
            alert("Offers not Added Successfully!");
            window.open("http://localhost/adminfinal/adoffers.php","_self")
            </script>
        <?php
    }
}
?>