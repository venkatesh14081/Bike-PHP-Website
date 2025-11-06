<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "hye2");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $updateQry = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $conn->prepare($updateQry);
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        echo "<div class='success'>Order status updated successfully!</div>";
        header("Location: admin_panel.php"); // Redirect back to admin panel
        exit();
    } else {
        echo "<div class='error'>Failed to update order status.</div>";
    }

    $stmt->close();
}

$conn->close();
?>
