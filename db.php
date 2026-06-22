<?php
// ============================================================
// db.php - Database Connection
// College Course Recommendation System
// ============================================================
// Establishes a MySQLi connection to the college_course_recommendation
// database running on localhost via XAMPP.
// ============================================================

$host     = 'localhost';
$dbname   = 'college_course_recommendation';
$username = 'root';
$password = '';  // Default XAMPP password is empty

// Create MySQLi connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif;padding:40px;text-align:center;color:#dc2626;'>
        <h2>&#9888; Database Connection Failed</h2>
        <p>" . htmlspecialchars($conn->connect_error) . "</p>
        <p>Please make sure XAMPP is running and the database is set up correctly.</p>
    </div>");
}

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");
?>
