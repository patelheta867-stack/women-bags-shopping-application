<?php include 'navbar.php'; 
include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Women's Bags</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 40%;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-top: -620px;
        }

        h1 {
            margin-top: 0;
            text-align: center;
        }

        fieldset {
            border: 1px solid #e6e6e6;
            padding: 20px;
            border-radius: 5px;
            width: 550px;
        }

        legend {
            font-size: 18px;
            padding: 0 10px;
            color: #666;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        select {
            height: 35px;
        }

        button {
            background-color: #a0522d;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .button-group input {
            width: 150px;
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
    <?php
            $ordid = $_GET['ordid'];
            $payment_id = $_GET['payid'];
            $sql = "SELECT * FROM payment_table WHERE payment_id='$payment_id'";
            $data = mysqli_query($conn, $sql);
            $row = mysqli_fetch_array($data);
    
            // Handle case where no data is found
            if (!$row) {
                echo "No payment details found.";
                exit;
            }
        ?>
        <div class="container">
            <form class="password-form" action="" method="POST">
                <fieldset>
                    <legend>Update Payment Details</legend>
                    <div class="form-group">
                        <label for="payment_id">Payment ID</label>
                        <input type="text" id="payment_id" name="payment_id" value="<?php echo htmlspecialchars($row['payment_id']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="order_id">Order ID</label>
                        <input type="text" id="order_id" name="order_id" value="<?php echo htmlspecialchars($row['order_id']); ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="order_status">Order Status</label>
                        <select id="order_status" name="order_status">
                            <option value="Cancelled" <?php echo ($row['order_status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            <option value="Delivered" <?php echo ($row['order_status'] === 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="On Way" <?php echo ($row['order_status'] === 'On Way') ? 'selected' : ''; ?>>On Way</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="payment_status">Payment Status</label>
                        <select id="payment_status" name="payment_status">
                            <option value="Paid" <?php echo ($row['payment_status'] === 'Paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="Pending" <?php echo ($row['payment_status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Cancelled" <?php echo ($row['payment_status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="button-group">
                        <input type="submit" name="payupd" value="Update">
                        <a href="adpayment.php"><input type="button" value="View Orders"></a>
                    </div>
                </fieldset>
            </form>
        </div>
    </body>
    </html>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payupd'])) {
        // Get the order status and payment status from the POST request
        $order_status = $_POST['order_status'];
        $payment_status = $_POST['payment_status'];
    
        // Assuming you passed the payment_id and order_id as hidden fields since they are disabled in the form
        $payment_id = $_POST['payment_id'];
    
        // Update query to set the new order status and payment status
        $sql = "UPDATE payment_table 
                SET order_status='$order_status', payment_status='$payment_status' 
                WHERE payment_id='$payment_id' AND order_id='$ordid'";
    
        // Execute the query
        if (mysqli_query($conn, $sql)) {
            // Redirect to a confirmation page or back to the orders page
            echo "<script>
                alert('Status Updated Successfully!');
                window.open('http://localhost/adminfinal/adpayment.php', '_self');
              </script>";
        } else {
            // Handle the error
            echo "<script>
                alert('Status not Updated Successfully!');
                window.open('http://localhost/adminfinal/adpayment.php', '_self');
              </script>";
        }
    }
    
    // Close the database connection
    mysqli_close($conn);
    ?>