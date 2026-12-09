<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Womens Bags</title>
    <style>
         body {
            font-family: Arial, sans-serif;
            display: flex;
            margin: 0;
        }
        .table-container {
            max-height: 500px; /* Adjust the height as needed */
            overflow-y: auto;
            border: 1px solid #ddd;
            width: 73%;
            margin-top: -610px;
            margin-left: 320px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            white-space: nowrap; /* Prevent text from wrapping */
        }

        th {
            background-color: #f2f2f2;
            position: sticky;
            top: 0;
            z-index: 2;
        }
        
        .update{
            width: 80px;
            height: 30px;
            background-color: #DEBBA7;
            cursor: pointer;
        }
        .delete{
            width: 80px;
            height: 30px;
            background-color: #F1CDA4;
            cursor: pointer;
        }

.catebtn{
    padding: 20px;
    margin-top: -580px;
    margin-left: 328px;
}
.catview{
    width: 100px;
    height: 40px;
    border-radius: 5px;
    cursor: pointer;
    border-style: groove;
    background-color: #BD784F;
    border-color: #92a8d1;
    font-size: 18px;
    color: white;
}
        
</style>
</head>
<body>
<?php include 'navbar.php' ?>
<?php include 'connection.php'; 

$query = "SELECT * FROM product_table";
$data = mysqli_query($conn,$query);
$total = mysqli_num_rows($data);

if($total != 0)
    {
        ?>
<div class="table-container">
<table>
        <thead>
            <tr>
                <th style="background-color: #BD784F;">Product ID</th>
                <th style="background-color: #BD784F;">Category ID</th>
                <th style="background-color: #BD784F;">Product Name</th>
                <th style="background-color: #BD784F;">Product Price</th>
                <th style="background-color: #BD784F;">Total Product Quantity</th>
                <th style="background-color: #BD784F;">Image 1</th>
                <th style="background-color: #BD784F;">Image 2</th>
                <th style="background-color: #BD784F;">Operation</th>
            </tr>
        </thead>
        <?php
        while($result = mysqli_fetch_assoc($data))
        {
            echo "<tbody>
                <tr>
                    <td>".$result["product_id"]."</td>
                    <td>".$result["category_id"]."</td>
                    <td>".$result["product_name"]."</td>
                    <td>".$result["product_price"]."</td>
                    <td>".$result["product_quantity"]."</td>
                    <td><img src='{$result['image1']}' alt='Image 1' width='100' height='100'></td>
                    <td><img src='{$result['image2']}' alt='Image 1' width='100' height='100'></td>
                    <td><a href='proupdate.php?proid=$result[product_id]'><input type='button' value='Update' name='update' class='update'>
                        <a href='prodelete.php?proid=$result[product_id]'><input type='button' value='Delete' name='delete' class='delete'></a></td>
                </tr>
            </tbody>";
        }
    }
    ?>
    </table>
</div>
    <section>
    <div class="catebtn">
                <a href="adindex.php"><input type="button" name="catb" class="catview" value="Back"></a>
            </div>
    </section>
    </body>
</html>