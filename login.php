<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['pwd'];

    try {
        $conn = new mysqli("localhost", "root", "", "hye2");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Select the user and role
        $qry = "SELECT * FROM sansa WHERE uname = ?";
        $stmt = $conn->prepare($qry);

        if (!$stmt) {
            die("Statement preparation failed: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if ($password === $row['pass']) {
                $_SESSION['user'] = $username;

                // Redirect based on role
                if ($row['role'] === 'admin') {
                    $_SESSION['admin'] = true;
                    header("Location: admin_panel.php"); // Redirect to admin panel
                } else {
                    header("Location: index1.html"); // Redirect to user homepage
                }
                exit();
            } else {
                echo "<div class='error'>Incorrect password.</div>";
            }
        } else {
            echo "<div class='error'>Username not found.</div>";
        }

        $stmt->close();
        $conn->close();
    } catch (Exception $e) {
        echo "<div class='error'>An error occurred: " . $e->getMessage() . "</div>";
    }
}
?>
