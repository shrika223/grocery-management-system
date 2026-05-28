<?php
include('session_m.php'); // Ensure session management

if (!isset($login_session)) {
    header('Location: admin_login.php');
    exit();
}

include("admin_header.php"); // Include the admin header
//include("db_connection.php"); // Include your database connection file
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Grocery Items</title>
    <link rel="stylesheet" type="text/css" href="css/add_food_items.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
</head>

<body>
    <button onclick="topFunction()" id="myBtn" title="Go to top">
        <span class="glyphicon glyphicon-chevron-up"></span>
    </button>

    <script type="text/javascript">
        window.onscroll = function() { scrollFunction(); };

        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                document.getElementById("myBtn").style.display = "block";
            } else {
                document.getElementById("myBtn").style.display = "none";
            }
        }

        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>

    <div class="container">
        <div class="col-xs-9">
            <div class="form-area">
                <form action="" method="POST" enctype="multipart/form-data">
                    <br style="clear: both">

                    <div class="form-group">
                        <label>Item Name (Must Be Characters)</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Item Name" required>
                    </div>

                    <div class="form-group">
                        <label>Item Price (Must Be Number)</label>
                        <input type="text" class="form-control" id="price" name="price" pattern="[0-9]+" placeholder="Item Price (INR)" required>
                    </div>

                    <div class="form-group">
                        <label>Item Description</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Item Description" required>
                    </div>

                    <div class="form-group">
                        <label>Item Image</label>
                        <input type="file" class="form-control" id="img" name="img" required>
                    </div>

                    <div class="form-group">
    <label>Select Restaurant</label>
    <select name="R_ID" class="form-control" required>
        <option value="">Select a Restaurant</option>
        <?php
            // Fetch restaurant names and IDs from the database
            $result = $conn->query("SELECT R_ID, name FROM restaurants");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['R_ID']) . "'>" . htmlspecialchars($row['name']) . "</option>";
            }
        ?>
    </select>
</div>

                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-primary pull-right">ADD ITEM</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

<?php
// Process Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Get form data
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);
    $R_ID = $conn->real_escape_string($_POST['R_ID']);

    // Check if restaurant ID exists
    $resCheck = $conn->query("SELECT R_ID FROM restaurants WHERE R_ID = '$R_ID'");
    if ($resCheck->num_rows == 0) {
        echo "<script>alert('Invalid Restaurant ID. Please select a valid restaurant.');</script>";
        exit();
    }

    // Handle File Upload
    $target_dir = "img/";
    $image_name = basename($_FILES["img"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["img"]["tmp_name"], $target_file)) {
        // Insert data into FOOD table
        $query = "INSERT INTO FOOD (name, price, description, images_path, R_ID) VALUES ('$name', '$price', '$description', '$target_file', '$R_ID')";
        if ($conn->query($query)) {
            echo "<script>alert('Item successfully added!'); window.location.href='add_grocery_items.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "File upload failed.";
    }
}

// Close DB connection
$conn->close();
?>
