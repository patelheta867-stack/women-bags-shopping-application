<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women Shopping Bags</title>
    <style>
.content {
    flex: 1;
    padding: 20px;
    box-sizing: border-box;
    background-color: #f9f9f9;
}

.about {
    background-color: white;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.about ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.about ul li {
    margin: 10px 0;
}

    </style>
</head>
<body>
<main class="content">
            <section class="about">
                <h2>Details</h2>
                <ul>
                    <li><strong>Full Name:    </strong><?php echo $_SESSION['fname']." ".$_SESSION['lname']; ?></li>
                    <li><strong>Email:    </strong><?php echo $_SESSION['email']; ?></li>
                    <!--<li><strong>Phone:</strong><?php echo $_SESSION['phone']; ?></li>
                    <li><strong>Address:</strong><?php echo $_SESSION['phone']; ?></li>-->
                </ul>
            </section>
        </main>
        </body>
</html>