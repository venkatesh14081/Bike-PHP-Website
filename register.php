<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $uname = $_POST['email'];
    $pass = $_POST['pwd'];
    $age = intval($_POST['age']);
    $gender = $_POST['gender'];
    $phno = intval($_POST['phone']);
    $addr = $_POST['address'];

    try {
        $conn = new mysqli("localhost", "root", "", "hye2");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $qry = "INSERT INTO sansa (fname, lname, uname, pass, age, gender, phno, addr) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($qry);
        $stmt->bind_param("ssssisis", $fname, $lname, $uname, $pass, $age, $gender, $phno, $addr);

        if ($stmt->execute()) {
            header("Location: login.html");
        } else {
            echo "Error inserting data: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
