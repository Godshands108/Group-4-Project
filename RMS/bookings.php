<?php
// bookings.php - Handle table bookings

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signup.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $table_type = $_POST['table_type'];
    $tables = $_POST['tables'];
    $user_id = $_SESSION['user_id'];

    // Calculate price
    $price_per_table = ($table_type == 'premium') ? 100 : 10;
    $total = $price_per_table * $tables;

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "rms";

    $conn = new mysqli($servername, $username, $password_db, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, date, time, guests, table_type, tables, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issisid", $user_id, $date, $time, $guests, $table_type, $tables, $total);
    if ($stmt->execute()) {
        echo "Booking successful! Total: $$total";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: bookings.html");
}
?>