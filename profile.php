<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="css/profile_style.css">
</head>
<body>
    <button class="btn-logout" onclick="window.location.href='logout.php'">Logout</button>

    <div class="profile-container">
        <?php
        session_start();
        if (isset($_SESSION['user'])) {
            $un = $_SESSION['user'];
            echo "<h1>Welcome, " . htmlspecialchars($un) . "!</h1>";

            try {
                $conn = new mysqli("localhost", "root", "", "hye2");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Fetch user details
                $qry = "SELECT * FROM sansa WHERE uname = ?";
                $stmt = $conn->prepare($qry);
                $stmt->bind_param("s", $un);
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    echo "<div class='profile-details'>";
                    echo "<p><strong>First Name:</strong> {$row['fname']}</p>";
                    echo "<p><strong>Last Name:</strong> {$row['lname']}</p>";
                    echo "<p><strong>Email:</strong> {$row['uname']}</p>";
                    echo "<p><strong>Age:</strong> {$row['age']}</p>";
                    echo "<p><strong>Gender:</strong> {$row['gender']}</p>";
                    echo "<p><strong>Phone:</strong> {$row['phno']}</p>";
                    echo "<p><strong>Address:</strong> {$row['addr']}</p>";
                    echo "</div>";
                }

                // Fetch user orders
                $orderQry = "SELECT o.order_id, g.item_name, o.order_date, o.status 
                             FROM orders o
                             JOIN guna g ON o.item_id = g.id
                             WHERE o.uname = ?";
                $orderStmt = $conn->prepare($orderQry);
                $orderStmt->bind_param("s", $un);
                $orderStmt->execute();
                $orderResult = $orderStmt->get_result();

                if ($orderResult->num_rows > 0) {
                    echo "<div class='order-details'>";
                    echo "<h3>Your Orders:</h3>";

                    while ($order = $orderResult->fetch_assoc()) {
                        echo "<p><strong>Order ID:</strong> {$order['order_id']}</p>";
                        echo "<p><strong>Item Name:</strong> {$order['item_name']}</p>";
                        echo "<p><strong>Order Date:</strong> {$order['order_date']}</p>";
                        echo "<p><strong>Status:</strong> {$order['status']}</p>";

                        if ($order['status'] === 'Confirmed' || $order['status'] === 'Delivered') {
                            echo "<div class='status-notify'>Your order status is now: <strong>{$order['status']}</strong></div>";
                        }

                        echo "<hr>";
                    }

                    echo "</div>";
                } else {
                    echo "<div class='order-details'><p>No orders found.</p></div>";
                }

                $stmt->close();
                $orderStmt->close();
                $conn->close();
            } catch (Exception $e) {
                echo "<p>Error: " . $e->getMessage() . "</p>";
            }
        } else {
            include 'login.html';
        }
        ?>

        <!-- Change Password Section -->
        <div class="password-change">
            <h3>Change Password</h3>
            <form method="POST" action="change_password.php">
                <input type="password" name="old_password" placeholder="Current Password" required>
                <input type="password" name="new_password" placeholder="New Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                <button type="submit">Update Password</button>
            </form>
        </div>
    </div>
</body>
</html>
