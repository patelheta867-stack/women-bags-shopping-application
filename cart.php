<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';

$userid = isset($_SESSION['userid']) ? (int)$_SESSION['userid'] : 0;
$message = '';



$cartid = 0;

if ($userid > 0) {

    $cartStmt = mysqli_prepare(
        $conn,
        "SELECT cart_id FROM cart_table WHERE user_id = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($cartStmt, "i", $userid);
    mysqli_stmt_execute($cartStmt);

    $cartResult = mysqli_stmt_get_result($cartStmt);
    $cartData = mysqli_fetch_assoc($cartResult);

    if ($cartData) {
        $cartid = (int)$cartData['cart_id'];
        $_SESSION['cartid'] = $cartid;
    } else {
        unset($_SESSION['cartid']);
    }

    mysqli_stmt_close($cartStmt);
}


// ========================================
// UPDATE CART QUANTITY
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['udcq'])) {

    $cartitemid = filter_input(INPUT_POST, 'cartitemid', FILTER_VALIDATE_INT);
    $new_quantity = filter_input(INPUT_POST, 'ucq', FILTER_VALIDATE_INT);

    if ($cartid > 0 && $cartitemid && $new_quantity && $new_quantity > 0) {

        // Check available product stock for this cart item.
        $stockStmt = mysqli_prepare(
            $conn,
            "SELECT p.product_quantity
             FROM cart_item_table ci
             INNER JOIN product_table p ON ci.product_id = p.product_id
             WHERE ci.cart_item_id = ? AND ci.cart_id = ?"
        );

        mysqli_stmt_bind_param(
            $stockStmt,
            "ii",
            $cartitemid,
            $cartid
        );

        mysqli_stmt_execute($stockStmt);

        $stockResult = mysqli_stmt_get_result($stockStmt);
        $stockData = mysqli_fetch_assoc($stockResult);

        mysqli_stmt_close($stockStmt);

        if ($stockData) {

            if ($new_quantity <= (int)$stockData['product_quantity']) {

                $updateStmt = mysqli_prepare(
                    $conn,
                    "UPDATE cart_item_table
                     SET quantity = ?
                     WHERE cart_item_id = ? AND cart_id = ?"
                );

                mysqli_stmt_bind_param(
                    $updateStmt,
                    "iii",
                    $new_quantity,
                    $cartitemid,
                    $cartid
                );

                if (mysqli_stmt_execute($updateStmt)) {
                    $_SESSION['cart_message'] = "Quantity updated successfully.";
                } else {
                    $_SESSION['cart_message'] = "Unable to update quantity.";
                }

                mysqli_stmt_close($updateStmt);

            } else {

                $_SESSION['cart_message'] = "Quantity exceeds available stock.";

            }

        } else {

            $_SESSION['cart_message'] = "Cart item not found.";

        }

    } else {

        $_SESSION['cart_message'] = "Please enter a valid quantity.";

    }

    header("Location: cart.php");
    exit;
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delit'])) {

    $cartitemid = filter_input(INPUT_POST, 'cartitemid', FILTER_VALIDATE_INT);

    if ($cartid > 0 && $cartitemid) {

        $deleteStmt = mysqli_prepare(
            $conn,
            "DELETE FROM cart_item_table
             WHERE cart_item_id = ? AND cart_id = ?"
        );

        mysqli_stmt_bind_param(
            $deleteStmt,
            "ii",
            $cartitemid,
            $cartid
        );

        if (mysqli_stmt_execute($deleteStmt)) {
            $_SESSION['cart_message'] = "Product removed from cart.";
        } else {
            $_SESSION['cart_message'] = "Unable to remove product.";
        }

        mysqli_stmt_close($deleteStmt);

    }

    header("Location: cart.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deletcrt'])) {

    if ($cartid > 0) {

        $deleteAllStmt = mysqli_prepare(
            $conn,
            "DELETE FROM cart_item_table WHERE cart_id = ?"
        );

        mysqli_stmt_bind_param(
            $deleteAllStmt,
            "i",
            $cartid
        );

        if (mysqli_stmt_execute($deleteAllStmt)) {
            $_SESSION['cart_message'] = "Your cart has been cleared.";
        } else {
            $_SESSION['cart_message'] = "Unable to clear cart.";
        }

        mysqli_stmt_close($deleteAllStmt);

    }

    header("Location: cart.php");
    exit;
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['onlythen'])) {

    if ($userid <= 0 || $cartid <= 0) {

        $_SESSION['cart_message'] = "Your cart is empty.";

        header("Location: cart.php");
        exit;
    }

    mysqli_begin_transaction($conn);

    try {

        // Get cart items and calculate total.
        $checkoutStmt = mysqli_prepare(
            $conn,
            "SELECT ci.product_id, ci.quantity, p.product_price, p.product_quantity
             FROM cart_item_table ci
             INNER JOIN product_table p ON ci.product_id = p.product_id
             WHERE ci.cart_id = ?"
        );

        mysqli_stmt_bind_param(
            $checkoutStmt,
            "i",
            $cartid
        );

        mysqli_stmt_execute($checkoutStmt);

        $checkoutResult = mysqli_stmt_get_result($checkoutStmt);

        $items = [];
        $total_amount = 0;

        while ($item = mysqli_fetch_assoc($checkoutResult)) {

            if ((int)$item['quantity'] > (int)$item['product_quantity']) {
                throw new Exception(
                    "Insufficient stock for one or more products."
                );
            }

            $items[] = $item;

            $total_amount +=
                (int)$item['quantity'] * (float)$item['product_price'];
        }

        mysqli_stmt_close($checkoutStmt);

        if (count($items) === 0) {
            throw new Exception("Your cart is empty.");
        }


        // Insert order.
        $order_date = date('Y-m-d H:i:s');

        $orderStmt = mysqli_prepare(
            $conn,
            "INSERT INTO order_table (user_id, total_amt, order_date)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $orderStmt,
            "ids",
            $userid,
            $total_amount,
            $order_date
        );

        if (!mysqli_stmt_execute($orderStmt)) {
            throw new Exception("Unable to place order.");
        }

        $order_id = mysqli_insert_id($conn);

        mysqli_stmt_close($orderStmt);


        // Insert all cart products into order_item_table.
        $orderItemStmt = mysqli_prepare(
            $conn,
            "INSERT INTO order_item_table
             (order_id, product_id, quantity, price)
             VALUES (?, ?, ?, ?)"
        );

        foreach ($items as $item) {

            $product_id = (int)$item['product_id'];
            $quantity = (int)$item['quantity'];
            $price = (float)$item['product_price'];

            mysqli_stmt_bind_param(
                $orderItemStmt,
                "iiid",
                $order_id,
                $product_id,
                $quantity,
                $price
            );

            if (!mysqli_stmt_execute($orderItemStmt)) {
                throw new Exception("Unable to save order products.");
            }
        }

        mysqli_stmt_close($orderItemStmt);


        // Clear cart after successful order.
        $clearStmt = mysqli_prepare(
            $conn,
            "DELETE FROM cart_item_table WHERE cart_id = ?"
        );

        mysqli_stmt_bind_param(
            $clearStmt,
            "i",
            $cartid
        );

        if (!mysqli_stmt_execute($clearStmt)) {
            throw new Exception("Unable to clear cart.");
        }

        mysqli_stmt_close($clearStmt);


        // Complete transaction.
        mysqli_commit($conn);

        $_SESSION['order_id'] = $order_id;

        header("Location: orderplace.php?order_id=" . $order_id);
        exit;

    } catch (Exception $e) {

        mysqli_rollback($conn);

        $_SESSION['cart_message'] = $e->getMessage();

        header("Location: cart.php");
        exit;
    }
}



if (isset($_SESSION['cart_message'])) {

    $message = $_SESSION['cart_message'];

    unset($_SESSION['cart_message']);
}




$total_amount = 0;
$cartItems = [];

if ($cartid > 0) {

    $cartItemsStmt = mysqli_prepare(
        $conn,
        "SELECT
            ci.cart_item_id,
            ci.quantity,
            p.product_id,
            p.product_name,
            p.product_price,
            p.product_quantity,
            p.image1,
            (ci.quantity * p.product_price) AS total_price
         FROM cart_item_table ci
         INNER JOIN product_table p
         ON ci.product_id = p.product_id
         WHERE ci.cart_id = ?
         ORDER BY ci.cart_item_id DESC"
    );

    mysqli_stmt_bind_param(
        $cartItemsStmt,
        "i",
        $cartid
    );

    mysqli_stmt_execute($cartItemsStmt);

    $cartItemsResult = mysqli_stmt_get_result($cartItemsStmt);

    while ($row = mysqli_fetch_assoc($cartItemsResult)) {

        $cartItems[] = $row;

        $total_amount += (float)$row['total_price'];
    }

    mysqli_stmt_close($cartItemsStmt);
}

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
            background-color: #CFB8A8;
            margin: 0;
            padding: 0;
        }

        .shopping-cart {
            display: flex;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 1100px;
            width: 90%;
            margin: 60px auto;
        }

        .cart-items, .summary {
            padding: 20px;
        }

        .cart-items {
            width: 65%;
            border-right: 1px solid #e0e0e0;
        }

        .cart-items h2 {
            margin: 0 0 20px 0;
        }

        .cart-items p {
            color: #666;
        }

        .item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .item img {
            width: 60px;
            height: 60px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            object-fit: contain;
        }

        .item-details {
            flex-grow: 1;
            margin-left: 10px;
        }

        .item-details h3 {
            margin: 0;
        }

        .item-details p {
            margin: 5px 0 0 0;
            color: #666;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .quantinum {
            width: 60px;
            text-align: center;
            border: 1px solid #e0e0e0;
            padding: 6px;
        }

        .price {
            width: 90px;
            text-align: right;
        }

        .remove {
            border: none;
            background: none;
            font-size: 18px;
            cursor: pointer;
            color: #e0e0e0;
        }

        .back-to-shop {
            display: inline-block;
            margin-top: 30px;
            color: #666;
            text-decoration: none;
        }

        .summary {
            width: 35%;
            background-color: #f8f8f8;
            box-sizing: border-box;
        }

        .summary h2 {
            margin: 0 0 20px 0;
        }

        .summary p {
            margin: 20px 0;
        }

        .total-price {
            font-size: 20px;
            font-weight: bold;
        }

        .checkout {
            width: 100%;
            border: none;
            background-color: #CA9675;
            color: white;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 30px;
            height: 40px;
        }

        .checkout:hover {
            background-color: #D4AB90;
        }

        input[type="submit"] {
            background-color: #CA9675;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #D4AB90;
        }

        .deleitem {
            border-radius: 40px;
        }

        .deletcrtall {
            margin-left: 20px;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            text-align: center;
            width: 50%;
            margin: 120px auto;
            box-sizing: border-box;
        }

        .bee {
            width: 40px;
            height: 40px;
            background-color: #fff;
            border-radius: 50%;
            position: relative;
            margin: 20px auto;
        }

        .bee::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background-color: #ffdd00;
            border-radius: 50%;
        }

        .bee::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background-color: #fff;
            border-radius: 50%;
            z-index: -1;
        }

        .bee-wings {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            background-color: transparent;
            border-left: 5px solid #ffdd00;
            border-right: 5px solid #ffdd00;
            transform-origin: 50% 100%;
            animation: flap 0.5s infinite;
        }

        @keyframes flap {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            50% {
                transform: translate(-50%, -50%) rotate(15deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(0deg);
            }
        }

        .box {
            width: 200px;
            height: 100px;
            background-color: #fff;
            border: 1px solid #ddd;
            margin: 20px auto;
            border-radius: 8px;
            position: relative;
        }

        .box::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150px;
            height: 1px;
            background-color: #ddd;
        }

        .box::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 1px;
            height: 70px;
            background-color: #ddd;
        }

        .ifn {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .ifnl {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        #ifnotlo {
            background-color: #CA9675;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        #ifnotlo:hover {
            background-color: #D4AB90;
        }

        .message {
            background-color: #fff3e9;
            border: 1px solid #CA9675;
            padding: 10px;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {

            .shopping-cart {
                flex-direction: column;
                width: 95%;
            }

            .cart-items,
            .summary {
                width: 100%;
                box-sizing: border-box;
            }

            .item {
                flex-wrap: wrap;
            }

            .container {
                width: 90%;
            }
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>


<?php if ($userid > 0 && count($cartItems) > 0): ?>


    <section class="shopping-cart">



        <div class="cart-items">

            <h2>Shopping Cart</h2>


            <?php if ($message != ''): ?>

                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <?php foreach ($cartItems as $cdat): ?>

                <div class="item">

                    <img
                        src="../adminfinal/<?php echo htmlspecialchars($cdat['image1']); ?>"
                        alt="<?php echo htmlspecialchars($cdat['product_name']); ?>"
                    >

                    <div class="item-details">

                        <h3>
                            <?php echo htmlspecialchars($cdat['product_name']); ?>
                        </h3>

                        <p>
                            GBP <?php echo number_format((float)$cdat['product_price'], 2); ?>
                        </p>

                    </div>


                    <!-- UPDATE QUANTITY FORM -->

                    <form action="cart.php" method="POST">

                        <div class="quantity">

                            <input
                                type="hidden"
                                name="cartitemid"
                                value="<?php echo (int)$cdat['cart_item_id']; ?>"
                            >

                            <input
                                type="number"
                                class="quantinum"
                                min="1"
                                max="<?php echo (int)$cdat['product_quantity']; ?>"
                                value="<?php echo (int)$cdat['quantity']; ?>"
                                name="ucq"
                                required
                            >

                            <input
                                type="submit"
                                value="Update"
                                name="udcq"
                            >

                            <p class="price">
                                GBP <?php echo number_format((float)$cdat['total_price'], 2); ?>
                            </p>

                        </div>

                    </form>

                    <form action="cart.php" method="POST">

                        <input
                            type="hidden"
                            name="cartitemid"
                            value="<?php echo (int)$cdat['cart_item_id']; ?>"
                        >

                        <input
                            type="submit"
                            class="deleitem"
                            name="delit"
                            value="X"
                        >

                    </form>

                </div>

            <?php endforeach; ?>


            <a href="category.php" class="back-to-shop">
                ← Back to shop
            </a>


            <!-- CANCEL ALL CART ITEMS -->

            <form action="cart.php" method="POST">

                <input
                    type="submit"
                    class="deletcrtall"
                    value="Cancel All"
                    name="deletcrt"
                    onclick="return confirm('Are you sure you want to remove all products from your cart?');"
                >

            </form>

        </div>

        <div class="summary">

            <h2>Summary</h2>

            <p class="total-price">

                TOTAL PRICE GBP
                <?php echo number_format($total_amount, 2); ?>

            </p>




            <form action="cart.php" method="POST">

                <input
                    type="hidden"
                    name="instod"
                    value="<?php echo htmlspecialchars($total_amount); ?>"
                >

                <input
                    type="submit"
                    class="checkout"
                    value="Checkout"
                    name="onlythen"
                >

            </form>

        </div>

    </section>


<?php else: ?>


    <div class="container">

        <div class="bee">

            <div class="bee-wings"></div>

        </div>

        <div class="box"></div>

        <h1 class="ifn">
            Your Cart is Empty
        </h1>

        <p class="ifnl">
            ADD Something to make me happy....!!!!
        </p>

        <a href="category.php">

            <button id="ifnotlo" class="ifnotlo">
                Go home
            </button>

        </a>

    </div>


<?php endif; ?>


<br><br><br><br>

<?php include 'footer.php'; ?>


</body>

</html>