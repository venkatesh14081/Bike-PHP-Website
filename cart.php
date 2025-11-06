<?php
session_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user'])) {
    echo "<div class='error'>Please log in first.</div>";
    include 'login.html';
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='error'>No ID found in the URL.</div>";
    exit();
}

$cid = $_GET['id'];
$username = $_SESSION['user']; // Get logged-in username

try {
    $conn = new mysqli("localhost", "root", "", "hye2");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $qry = "SELECT * FROM guna WHERE id = ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("s", $cid);
    $stmt->execute();

    $result = $stmt->get_result();

    echo "<link rel='stylesheet' href='style.css'>"; // Linking the CSS file

    if ($result->num_rows > 0) {
        echo "<div class='success'>Added to the cart successfully!</div>";

        while ($row = $result->fetch_assoc()) {
            $imagePath = str_replace('C:/xampp/htdocs', '', $row['item_img']);

            echo "<div class='product-card'>";
            echo "<div class='cart-details'>Here are the details of your cart:</div>";
            echo "<img src='{$imagePath}' alt='Product Image'>";
            echo "<div class='product-info'>";
            echo "<h2>{$row['item_name']}</h2>";
            echo "<p><strong>ID:</strong> {$row['id']}</p>";
            echo "<p><strong>Price:</strong> ₹{$row['item_price']}</p>";
            echo "<p><strong>Description:</strong> {$row['item_desc']}</p>";
            echo "</div></div>";

            // Insert order details into 'orders' table
            $order_date = date("Y-m-d H:i:s");
            $insertOrder = "INSERT INTO orders (uname, item_id, order_date) VALUES (?, ?, ?)";
            $orderStmt = $conn->prepare($insertOrder);
            $orderStmt->bind_param("sss", $username, $cid, $order_date);
            $orderStmt->execute();

            if ($orderStmt->affected_rows > 0) {
                echo "<div class='success order-message'>Order successfully added to your orders list!</div>";
            } else {
                echo "<div class='error'>Failed to add order to database.</div>";
            }

            $orderStmt->close();
        }
    } else {
        echo "<div class='error'>No product found with the given ID.</div>";
    }

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
}
?>

<style>
    body {
        background: linear-gradient(135deg, #1e3c72, #2a5298); /* Dark Blue Gradient */
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    .product-card {
        background-color: rgba(0, 0, 0, 0.8);
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.7);
        max-width: 400px;
        width: 100%;
        margin-bottom: 20px;
    }
    img {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .cart-details {
        font-weight: bold;
        font-size: 18px;
        margin-bottom: 15px;
    }
    .success, .error {
        text-align: center;
        padding: 10px 20px;
        margin-bottom: 15px;
        border-radius: 8px;
        width: 100%;
        max-width: 400px;
    }
    .success { background-color: #28a745; }
    .error { background-color: #dc3545; }
    .order-message {
        margin-top: 15px; /* Ensures the order success appears below the card */
    }
</style>
