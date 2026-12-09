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
        .table-container {
            max-height: 500px; /* Adjust the height as needed */
            overflow-y: auto;
            border: 1px solid #ddd;
            width: 73%;
            margin-top: -570px;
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
        .undelete{
            width: 80px;
            height: 30px;
            background-color: #F2E0D3;
            cursor: pointer;
        }
        .form-popup {
  display: none;
  position: fixed;
  bottom: 0;
  right: 25px;
  border: 3px solid #f1f1f1;
  z-index: 9;
  width: 500px;
  
}
.form-container {
  max-width: 600px;
  padding: 10px;
  background-color: #F1E4DB;
}
.form-container input[type=text]{
    width: 80%;
  padding: 10px;
  margin: 5px 0 22px 0;
  border: none;
  background: #f1f1f1;
}
.catebtn{
    padding: 20px;
    margin-top: -430px;
    margin-left: 300px;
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


$query = "SELECT * FROM category_table";
$data = mysqli_query($conn,$query);
$total = mysqli_num_rows($data);

    if($total != 0)
    {
        ?>
<div class="table-container">        
<table>
        <thead>
            <tr>
                <th style="background-color: #BD784F;">Category ID</th>
                <th style="background-color: #BD784F;">Category Name</th>
                <th style="background-color: #BD784F;">Category Is Deleted</th>
                <th style="background-color: #BD784F;">Operation</th>
            </tr>
        </thead>
        <?php
        while($result = mysqli_fetch_assoc($data))
        {
            echo "<tbody>
                <tr>
                    <td>".$result["category_id"]."</td>
                    <td>".$result["category_name"]."</td>
                    <td>".$result["is_deleted"]."</td>
                    <td><a href='catupdate.php?catid=$result[category_id]'><input type='button' value='Update' name='update' class='update'></a>
                        <a href='catdelete.php?catid=$result[category_id]'><input type='button' value='Delete' name='delete' class='delete'></a>
                        <a href='catundelete.php?catid=$result[category_id]'><input type='button' value='Undelete' name='undelete' class='undelete'></a>
                </tr>
            </tbody>";
        }
    }
    ?>
    </table>
</div>
    <section>
    <div class="catebtn">
                <a href="adcategory.php"><input type="button" name="catb" class="catview" value="Back"></a>
            </div>
    </section>
</body>
</html>