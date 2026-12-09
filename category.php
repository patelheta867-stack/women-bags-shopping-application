<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connection.php';

$userid = isset($_SESSION['userid']) ? (int)$_SESSION['userid'] : 0;
$message = '';


// ========================================
// ADD PRODUCT TO CART
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addtoc'])) {

    if ($userid <= 0) {
        header("Location: login.php");
        exit;
    }

    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$product_id || !$quantity || $quantity < 1) {
        $_SESSION['category_message'] = "Please select a valid quantity.";
        header("Location: category.php");
        exit;
    }

    mysqli_begin_transaction($conn);

    try {

        // Check product stock
        $productStmt = mysqli_prepare(
            $conn,
            "SELECT product_quantity FROM product_table WHERE product_id = ?"
        );

        mysqli_stmt_bind_param($productStmt, "i", $product_id);
        mysqli_stmt_execute($productStmt);

        $productResult = mysqli_stmt_get_result($productStmt);
        $product = mysqli_fetch_assoc($productResult);

        mysqli_stmt_close($productStmt);

        if (!$product) {
            throw new Exception("Product not found.");
        }

        if ($quantity > (int)$product['product_quantity']) {
            throw new Exception("Selected quantity is more than available stock.");
        }


        // Find user's cart
        $cartStmt = mysqli_prepare(
            $conn,
            "SELECT cart_id FROM cart_table WHERE user_id = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cartStmt, "i", $userid);
        mysqli_stmt_execute($cartStmt);

        $cartResult = mysqli_stmt_get_result($cartStmt);
        $cart = mysqli_fetch_assoc($cartResult);

        mysqli_stmt_close($cartStmt);


        // Create cart if it does not exist
        if ($cart) {

            $cart_id = (int)$cart['cart_id'];

        } else {

            $created_at = date('Y-m-d H:i:s');

            $insertCartStmt = mysqli_prepare(
                $conn,
                "INSERT INTO cart_table (user_id, created_at) VALUES (?, ?)"
            );

            mysqli_stmt_bind_param(
                $insertCartStmt,
                "is",
                $userid,
                $created_at
            );

            if (!mysqli_stmt_execute($insertCartStmt)) {
                throw new Exception("Could not create cart.");
            }

            $cart_id = mysqli_insert_id($conn);

            mysqli_stmt_close($insertCartStmt);
        }


        // Check whether product already exists in cart
        $itemStmt = mysqli_prepare(
            $conn,
            "SELECT cart_item_id, quantity
             FROM cart_item_table
             WHERE cart_id = ? AND product_id = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param(
            $itemStmt,
            "ii",
            $cart_id,
            $product_id
        );

        mysqli_stmt_execute($itemStmt);

        $itemResult = mysqli_stmt_get_result($itemStmt);
        $cartItem = mysqli_fetch_assoc($itemResult);

        mysqli_stmt_close($itemStmt);


        if ($cartItem) {

            // Update existing product quantity
            $newQuantity = (int)$cartItem['quantity'] + $quantity;

            if ($newQuantity > (int)$product['product_quantity']) {
                throw new Exception("Cart quantity exceeds available stock.");
            }

            $cart_item_id = (int)$cartItem['cart_item_id'];

            $updateStmt = mysqli_prepare(
                $conn,
                "UPDATE cart_item_table
                 SET quantity = ?
                 WHERE cart_item_id = ?"
            );

            mysqli_stmt_bind_param(
                $updateStmt,
                "ii",
                $newQuantity,
                $cart_item_id
            );

            if (!mysqli_stmt_execute($updateStmt)) {
                throw new Exception("Could not update cart.");
            }

            mysqli_stmt_close($updateStmt);

            $_SESSION['category_message'] = "Cart quantity updated successfully.";

        } else {

            // Insert new cart item
            $insertItemStmt = mysqli_prepare(
                $conn,
                "INSERT INTO cart_item_table
                 (cart_id, product_id, quantity)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insertItemStmt,
                "iii",
                $cart_id,
                $product_id,
                $quantity
            );

            if (!mysqli_stmt_execute($insertItemStmt)) {
                throw new Exception("Could not add product to cart.");
            }

            mysqli_stmt_close($insertItemStmt);

            $_SESSION['category_message'] = "Product added to cart successfully.";
        }

        mysqli_commit($conn);

    } catch (Exception $e) {

        mysqli_rollback($conn);

        $_SESSION['category_message'] = $e->getMessage();
    }

    header("Location: category.php");
    exit;
}


// ========================================
// DISPLAY MESSAGE
// ========================================

if (isset($_SESSION['category_message'])) {
    $message = $_SESSION['category_message'];
    unset($_SESSION['category_message']);
}


// ========================================
// CATEGORY AND PRICE FILTER
// ========================================

$category_id = null;
$max_price = null;

if (isset($_GET['category_id'])) {
    $category_id = filter_input(
        INPUT_GET,
        'category_id',
        FILTER_VALIDATE_INT
    );
}

if (isset($_GET['price_range'])) {
    $max_price = filter_input(
        INPUT_GET,
        'price_range',
        FILTER_VALIDATE_INT
    );
}

if ($category_id === false || $category_id < 1) {
    $category_id = null;
}

if ($max_price === false || $max_price < 40 || $max_price > 200) {
    $max_price = null;
}


// ========================================
// GET CATEGORIES
// ========================================

$categoryResult = mysqli_query(
    $conn,
    "SELECT category_id, category_name
     FROM category_table
     WHERE is_deleted = 0
     ORDER BY category_name"
);


// ========================================
// GET PRODUCTS
// ========================================

$sql = "SELECT p.*
        FROM product_table p
        INNER JOIN category_table c
        ON p.category_id = c.category_id
        WHERE c.is_deleted = 0";

$types = "";
$params = [];

if ($category_id !== null) {

    $sql .= " AND p.category_id = ?";

    $types .= "i";
    $params[] = $category_id;
}

if ($max_price !== null) {

    $sql .= " AND p.product_price <= ?";

    $types .= "i";
    $params[] = $max_price;
}

$sql .= " ORDER BY p.product_id DESC";

$productStmt = mysqli_prepare($conn, $sql);

if ($types !== "") {
    mysqli_stmt_bind_param($productStmt, $types, ...$params);
}

mysqli_stmt_execute($productStmt);

$productResult = mysqli_stmt_get_result($productStmt);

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
            background-color: #f9f9f9;
        }

        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            display: flex;
            flex: 1;
        }

        .sidebar {
            background-color: #fff;
            padding: 1rem;
            width: 220px;
            min-width: 220px;
            border-right: 1px solid #ddd;
            box-sizing: border-box;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #007bff;
            font-size: 16px;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .filter-group {
            margin-top: 20px;
        }

        .filter-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        .filter-group input[type="range"] {
            width: 100%;
            margin-bottom: 10px;
        }

        .range-values {
            display: flex;
            justify-content: space-between;
            gap: 5px;
        }

        .products {
            flex: 1;
            padding: 1rem;
            min-width: 0;
        }

        .products h2 {
            margin-top: 0;
        }

        .filter-button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            cursor: pointer;
            margin-bottom: 1rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 290px));
            gap: 1rem;
        }

        .product-item {
            background-color: white;
            padding: 1rem;
            border: 1px solid #ddd;
            text-align: center;
            box-sizing: border-box;
        }

        .product-item img {
            width: 100%;
            max-width: 240px;
            height: 190px;
            object-fit: contain;
        }

        .product-item h3 {
            margin: 0.5rem 0;
        }

        input[type="submit"],
        input[type="button"] {
            background-color: #CA9675;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            cursor: pointer;
        }

        .proimge {
            width: 80px;
            padding: 6px;
        }

        .product-item form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .message {
            padding: 10px 14px;
            margin-bottom: 15px;
            background-color: #fff3e9;
            border: 1px solid #CA9675;
            color: #533b2d;
        }

        @media (max-width: 768px) {

            .main-content {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                border-right: none;
                border-bottom: 1px solid #ddd;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            }

        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>


<div class="container">

    <section class="main-content">

        <!-- SIDEBAR -->

        <aside class="sidebar">

            <ul>

                <li><strong>Category</strong></li>

                <?php if ($categoryResult && mysqli_num_rows($categoryResult) > 0): ?>

                    <?php while ($c = mysqli_fetch_assoc($categoryResult)): ?>

                        <li>
                            <a href="category.php?category_id=<?php echo (int)$c['category_id']; ?>">
                                <?php echo htmlspecialchars($c['category_name']); ?>
                            </a>
                        </li>

                    <?php endwhile; ?>

                <?php endif; ?>

                <li>
                    <a href="category.php">View All</a>
                </li>

            </ul>


            <!-- PRICE FILTER -->

            <div class="filter-group">

                <form method="GET" action="category.php">

                    <?php if ($category_id !== null): ?>

                        <input
                            type="hidden"
                            name="category_id"
                            value="<?php echo (int)$category_id; ?>"
                        >

                    <?php endif; ?>


                    <label for="price_range">Price</label>

                    <input
                        type="range"
                        id="price_range"
                        name="price_range"
                        min="40"
                        max="200"
                        step="10"
                        value="<?php echo $max_price !== null ? (int)$max_price : 200; ?>"
                        oninput="this.nextElementSibling.querySelector('output').value = this.value"
                    >

                    <div class="range-values">

                        <span>GBP.40</span>

                        <output>
                            <?php echo $max_price !== null ? (int)$max_price : 200; ?>
                        </output>

                        <span>GBP.200</span>

                    </div>

                    <input
                        type="submit"
                        value="Filter"
                        class="filter-button"
                    >

                </form>

            </div>

        </aside>


        <!-- PRODUCTS -->

        <section class="products">

            <h2>Products</h2>


            <?php if ($message != ''): ?>

                <div class="message">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php endif; ?>


            <div class="product-grid">

                <?php if ($productResult && mysqli_num_rows($productResult) > 0): ?>

                    <?php while ($p = mysqli_fetch_assoc($productResult)): ?>

                        <div class="product-item">

                            <img
                                src="../adminfinal/<?php echo htmlspecialchars($p['image1']); ?>"
                                alt="<?php echo htmlspecialchars($p['product_name']); ?>"
                            >

                            <h3>
                                <?php echo htmlspecialchars($p['product_name']); ?>
                            </h3>

                            <p>
                                GBP <?php echo number_format((float)$p['product_price'], 2); ?>
                            </p>


                            <?php if ((int)$p['product_quantity'] > 0): ?>


                                <?php if ($userid > 0): ?>

                                    <!-- LOGGED IN USER -->

                                    <form action="" method="POST">

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?php echo (int)$p['product_id']; ?>"
                                        >

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="<?php echo (int)$p['product_quantity']; ?>"
                                            value="1"
                                            class="proimge"
                                            required
                                        >

                                        <input
                                            type="submit"
                                            name="addtoc"
                                            value="Add to Cart"
                                        >

                                    </form>


                                <?php else: ?>

                                    <!-- GUEST USER -->

                                    <a href="login.php">

                                        <input
                                            type="button"
                                            value="Login to Add to Cart"
                                        >

                                    </a>

                                <?php endif; ?>


                            <?php else: ?>

                                <p>Out of stock</p>

                            <?php endif; ?>

                        </div>

                    <?php endwhile; ?>


                <?php else: ?>

                    <p>No products found.</p>

                <?php endif; ?>

            </div>

        </section>

    </section>

</div>


<?php

mysqli_stmt_close($productStmt);

include 'footer.php';

?>

</body>

</html>