<?php
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if admin is logged in
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    echo "<div class='error'>Access denied. Admins only.</div>";
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "hye2");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders
$qry = "SELECT o.order_id, o.uname, g.item_name, o.order_date, o.status 
        FROM orders o
        JOIN guna g ON o.item_id = g.id";
$result = $conn->query($qry);

// CSS for styling
echo "<link rel='stylesheet' href='css/admin_style.css'>";

echo "<div class='admin-container'>";
echo "<h1>Order Management</h1>";

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Order ID</th>
            <th>Username</th>
            <th>Item Name</th>
            <th>Order Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['order_id']}</td>";
        echo "<td>{$row['uname']}</td>";
        echo "<td>{$row['item_name']}</td>";
        echo "<td>{$row['order_date']}</td>";
        echo "<td>{$row['status']}</td>";
        echo "<td>
                <form method='POST' action='update_status.php'>
                    <input type='hidden' name='order_id' value='{$row['order_id']}'>
                    <select name='status'>
                        <option value='Pending' " . ($row['status'] == 'Pending' ? 'selected' : '') . ">Pending</option>
                        <option value='Confirmed' " . ($row['status'] == 'Confirmed' ? 'selected' : '') . ">Confirmed</option>
                        <option value='Delivered' " . ($row['status'] == 'Delivered' ? 'selected' : '') . ">Delivered</option>
                    </select>
                    <button type='submit'>Update</button>
                </form>
              </td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No orders found.</p>";
}

echo "</div>";
$conn->close();
?>