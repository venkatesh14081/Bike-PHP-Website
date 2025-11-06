<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        echo "<div class='error'>New passwords do not match.</div>";
        exit();
    }

    try {
        $conn = new mysqli("localhost", "root", "", "hye2");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $username = $_SESSION['user'];

        // Step 1: Fetch Current Password
        $qry = "SELECT pass FROM sansa WHERE uname = ?";
        $stmt = $conn->prepare($qry);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Step 2: Verify Old Password
            if ($old_password === $row['pass']) {
                // Step 3: Update New Password
                $result->free(); // Clear previous result set
                $stmt->close();  // Close previous statement

                $updateQry = "UPDATE sansa SET pass = ? WHERE uname = ?";
                $updateStmt = $conn->prepare($updateQry);
                $updateStmt->bind_param("ss", $new_password, $username);
                $updateStmt->execute();

                if ($updateStmt->affected_rows > 0) {
                    echo "<div class='success'>Password updated successfully! Redirecting...</div>";
                    echo "<script>
                            setTimeout(function() {
                                window.location.href = 'index1.html'; // Redirect to homepage
                            }, 2000);
                          </script>";
                } else {
                    echo "<div class='error'>Failed to update password.</div>";
                }

                $updateStmt->close();
            } else {
                echo "<div class='error'>Incorrect old password.</div>";
            }
        } else {
            echo "<div class='error'>User not found.</div>";
        }
        $conn->close();
    } catch (Exception $e) {
        echo "<div class='error'>Error: " . $e->getMessage() . "</div>";
    }
}
?>
