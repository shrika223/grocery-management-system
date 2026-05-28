<?php
session_start();
require 'connection.php';
$conn = Connect();

// Redirect if user is not logged in
if (!isset($_SESSION['login_user2'])) {
    header("location: customerlogin.php");
    exit();
}

?>

<html>

<head>
    <title>Cart | Order Confirmation</title>
    <link rel="stylesheet" type="text/css" href="css/payment.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
</head>

<body>

    <button onclick="topFunction()" id="myBtn" title="Go to top">
        <span class="glyphicon glyphicon-chevron-up"></span>
    </button>

    <script type="text/javascript">
        window.onscroll = function () { scrollFunction(); };

        function scrollFunction() {
            document.getElementById("myBtn").style.display = (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) ? "block" : "none";
        }

        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>

    <?php include("userdash_header.php"); ?>

    <?php
    // Ensure the cart is not empty
    if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
        echo "<div class='container'><div class='jumbotron'><h1>Your cart is empty!</h1></div></div>";
        exit();
    }

    $gtotal = 0;
    $username = $_SESSION["login_user2"];
    $order_date = date('Y-m-d');

    // Prepare SQL query with placeholders
    $stmt = $conn->prepare("INSERT INTO ORDERS (F_ID, foodname, price, quantity, order_date, username) VALUES (?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    foreach ($_SESSION["cart"] as $values) {
        $F_ID = $values["food_id"];
        $foodname = $values["food_name"];
        $quantity = $values["food_quantity"];
        $price = $values["food_price"];
        $total = $quantity * $price;
        $gtotal += $total;

        // Bind parameters and execute query
        $stmt->bind_param("isdiss", $F_ID, $foodname, $price, $quantity, $order_date, $username);
        $success = $stmt->execute();

        if (!$success) {
            die("Error inserting order: " . $stmt->error);
        }
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
    ?>

    <div class="container">
        <div class="jumbotron">
            <h1>Confirm Your Order</h1>
        </div>
    </div>

    <br>
    <h1 class="text-center">Total: &#8377;<?php echo number_format($gtotal, 2); ?>/-</h1>

    <br>
    <h1 class="text-center">
        <a href="COD.php"><button class="btn btn-success"><span class="glyphicon glyphicon-credit-card"></span> ORDER NOW</button></a>
    </h1>

    <br><br><br><br><br><br>

</body>

</html>
