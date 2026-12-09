<?php include 'header.php';
include 'connection.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color:#CFB8A8;
        }
        section {
            margin: 20px auto;
            padding: 20px;
            max-width: 800px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .address, .payment {
            margin-top: 20px;
        }
         .payment select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .addrspace{
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            height: 40px;
        }
        .namespace{
            width: 20%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            height: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            color: #fff;
            background-color: #CA9675;
            border: none;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
<br><br>
<section>
<?php
// Your database connection code here
// $conn = new mysqli($servername, $username, $password, $dbname);

if (isset($_SESSION['userid'])) {
    $userid = $_SESSION['userid'];

    if (isset($_GET['order_id'])) {
        $order_id = $_GET['order_id'];

        // Corrected query with PHP variable substitution
        $dispord = "SELECT ordt.order_id, ordt.order_date, ordit.product_id, prot.product_name, ordit.quantity, ordit.price, (ordit.quantity * ordit.price) AS total_price
                    FROM order_table ordt
                    JOIN order_item_table ordit ON ordt.order_id = ordit.order_id
                    JOIN product_table prot ON ordit.product_id = prot.product_id
                    WHERE ordt.order_id = '$order_id'";

        $orddata = mysqli_query($conn, $dispord);

        if (!$orddata) {
            die('Query Error: ' . mysqli_error($conn));
        }

        $total = mysqli_num_rows($orddata);
        //echo $total;

        if ($total > 0) {
            echo '<h2>Your Order</h2>';

            echo '<table>
                <thead>
                    <tr>
                        <th style="background-color: #CA9675;">Product Name</th>
                        <th style="background-color: #CA9675;">Product Price</th>
                        <th style="background-color: #CA9675;">Quantity</th>
                        <th style="background-color: #CA9675;">Total Price</th>
                    </tr>
                </thead>
                <tbody>';

            $totalOrderPrice = 0;

            while ($orddetil = mysqli_fetch_array($orddata)) {
                $totalOrderPrice += $orddetil['total_price'];
                echo '<tr>';
                echo '<td>' . $orddetil['product_name'] . '</td>';
                echo '<td>' . $orddetil['price'] . '</td>';
                echo '<td>' . $orddetil['quantity'] . '</td>';
                echo '<td>' . $orddetil['total_price'] . '</td>';
                echo '</tr>';
            }

            echo '</tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="background-color: #CA9675;">Total</th>
                        <th style="background-color: #CA9675;">' . $totalOrderPrice . '</th>
                    </tr>
                </tfoot>
            </table>';
        } else {
            echo '<p>No order found for this ID.</p>';
        }

        $getadd = "SELECT ordt.order_id, ordt.order_date, ordt.user_id, umt.user_id, umt.user_fname, umt.user_lname, umt.user_address
           FROM order_table ordt
           JOIN user_master_table umt ON ordt.user_id = umt.user_id
           WHERE ordt.order_id = '$order_id' AND umt.user_id = '$userid'";

            $arddisp = mysqli_query($conn, $getadd);
            $t = mysqli_num_rows($arddisp);

            if ($t > 0) {
                $row = mysqli_fetch_assoc($arddisp);
                $useadd = $row['user_address'];
                $userfn = $row['user_fname'];
                $useln = $row['user_lname'];

                ?>

                <div class="address">
                    <h2>Your Details</h2>
                    <label for="userfname">First Name:&nbsp;&nbsp;</label>
                    <input type="text" class="namespace" id="userfname" name="userfname" placeholder="<?php echo $userfn; ?>">
                    <label for="userlname">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Last Name:&nbsp;&nbsp;</label>
                    <input type="text" class="namespace" id="userlname" name="userlname" placeholder="<?php echo $useln; ?>"><br>
                    <label for="address">Address:</label>
                    <input type="text" class="addrspace" id="address" name="address" placeholder="<?php echo $useadd; ?>">
                </div>

                <?php
            } else {
                echo "No address found.";
            }
            ?>

            <form action="" method="POST">
                <div class="payment">
                <h2>Payment Options</h2>
                <label for="payment-method">Choose a payment method:</label>
                <select id="payment-method" name="payment-method">
                    <option value="Cash On Delivery">Cash On Delivery</option>
                </select>
                <input type="submit" name="placeord"class="btn" value="Place Order"></a>
                <input type="submit" name="cancelord"class="btn" value="Cancel Order">
                </div>
            <form>
            <?php
            if(isset($_POST['placeord'])){
            $payment_method = $_POST['payment-method'];
            $curttim = date('Y-m-d H:i:s');
            // Insert the payment record with default values
            $insertQuery = "INSERT INTO payment_table (order_id, payment_method, payment_date, payment_status, order_status)
                                SELECT 
                                    '$order_id', 
                                    'Cash On Delivery', 
                                    DATE_ADD(order_date, INTERVAL 1 DAY),
                                    'Pending',
                                    'On Way'
                                FROM order_table
                                WHERE order_id = '$order_id'";

                            if ($conn->query($insertQuery) === TRUE) {
                                //echo "Record inserted successfully into payment_table.<br>";
                                    } else {
                                        //echo "Error enabling event scheduler: " . $conn->error . "<br>";
                                    }
                            $eventSchedulerQuery = "SET GLOBAL event_scheduler = ON;";
                                if ($conn->query($eventSchedulerQuery) === TRUE) {
                                        //echo "Event scheduler enabled successfully.<br>";
                            } else {
                                echo "Error inserting record: " . $conn->error . "<br>";
                            }
                            
                            $createEventQuery = "CREATE EVENT update_payment_status_event_{$order_id}
                                                    ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 1 DAY
                                                    DO
                                                    UPDATE payment_table
                                                    SET payment_status = 'Paid', order_status = 'Delivered'
                                                    WHERE order_id = '$order_id' AND payment_status = 'Pending' AND order_status = 'On Way'";

                                            if ($conn->query($createEventQuery) === TRUE) {
                                                //echo "Event created successfully.<br>";
                                                ?>
                                                <script>
                                                    alert('Order Placed Successfully!');
                                                    window.open("http://localhost/henalweb/final%20sd_P/category.php","_self")
                                                </script>
                                                <?php
                                            } else {
                                                //echo "Error creating event: " . $conn->error . "<br>";
                                            }

            }// Create an event to update payment_status and order_status after 3 minute
            if(isset($_POST['cancelord'])){
                $payment_method = $_POST['payment-method'];
                $curttim = date('Y-m-d H:i:s');
                // Insert the payment record with default values
                $insertQuery = "INSERT INTO payment_table (order_id, payment_method, payment_date, payment_status, order_status)
                                    SELECT 
                                        '$order_id', 
                                        'Cash On Delivery', 
                                        '$curttim',
                                        'Cancelled',
                                        'Cancelled'
                                    FROM order_table
                                    WHERE order_id = '$order_id'";
    
                                if ($conn->query($insertQuery) === TRUE) {
                                    //echo "Record inserted successfully into payment_table.<br>";
                                    ?>
                                                <script>
                                                    alert('Order Cancelled Successfully!');
                                                    window.open("http://localhost/henalweb/final%20sd_P/category.php","_self")
                                                </script>
                                                <?php
                                        } else {
                                            ?>
                                                <script>
                                                    alert('Order Not cancelled Successfully!');
                                                    window.open("http://localhost/henalweb/final%20sd_P/category.php","_self")
                                                </script>
                                                <?php
                                        }
                                    }

    } else {
        echo '<p>No order ID specified.</p>';
    }
} else {
    echo '<p>User not logged in.</p>';
}
?>  

</section><br><br>
<?php include 'footer.php'; ?>
</body>
</html>