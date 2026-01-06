<?php
// db.php
$host = 'localhost';
$user = 'root';      // Default XAMPP user
$pass = '';          // Default XAMPP password (leave empty)
$db_name = 'movie_db';

$conn = new mysqli($host, $user, $pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>