<?php
// order.php - Handle order placement

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signup.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    $user_id = $_SESSION['user_id'];

    // Assume cart is sent as JSON or something, but for simplicity, just save order
    // In real, parse cart

    // Database
    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "rms";

    $conn = new mysqli($servername, $username, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, name, email, phone, address, payment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $user_id, $name, $email, $phone, $address, $payment);
    if ($stmt->execute()) {
        echo "Order placed successfully!";
        // Clear cart if needed
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: order.html");
}
?>