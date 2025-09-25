<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "event_management"; // Set to the correct database name

try {
    // Create a new PDO instance
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Set PDO attributes for better security and error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // echo "Connected successfully to event_management database."; // Optional: for testing
} catch(PDOException $e) {
    // Handle connection errors
    echo "Connection failed: " . $e->getMessage();
    // You could also log the error instead of echoing it
    exit(); // Stop script execution on failure
}
?>