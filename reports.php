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
        h3{
            align: center;
        }
        .repmon{
            width: 320px;
            height: 340px;
            border: 1px solid black;
            margin-left: 500px;
            margin-top: -590px;
        }
        .catebtn{
            width: 80%;
            height: 310px;
            margin-left: 50px;
        }
        .ordview{
    width: 140px;
    height: 40px;
    border-radius: 5px;
    cursor: pointer;
    border-style: groove;
    background-color: #BD784F;
    border-color: #92a8d1;
    font-size: 18px;
    color: white;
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
/* .sidebar {
    width: 200px;
    background-color: #343a40;
    color: white;
    padding: 20px;
    height: 600px;
}

.sidebar h2 {
    font-size: 18px;
    margin-bottom: 20px;
}

.sidebar ul {
    list-style-type: none;
    padding: 0;
}

.sidebar ul li {
    margin-bottom: 10px;
}

.sidebar ul li a {
    color: white;
    text-decoration: none;
}

.sidebar ul li a:hover {
    text-decoration: underline;
} */
</style>
<body>
<?php include_once 'navbar.php'; 
 include_once 'connection.php';  ?>
<section  class="repmon" style="width: 40%;">
    <form action="pdf.php" method="GET">
        <div class="catebtn">
            <h3> Generate Reports of Orders </h3>
            <label for="start_date">Start Date:</label>
            <input type="date" class="" name="start_date" id="start_date" required><br><br>
            <label for="end_date">End Date:</label>
            <input type="date" name="end_date" id="end_date" required><br><br>
            <input type="text" name="id1" placeholder="Enter Report Name"><br><br>
            <input type="submit" class="ordview" name="pdf" id="pdf" value="Generate PDF">
        </div>
    </form>
</section>
</body>
</html>
