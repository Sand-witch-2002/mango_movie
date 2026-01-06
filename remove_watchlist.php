<?php
// remove_watchlist.php
session_start(); // 1. Start Session
include 'db.php';

// 2. Security Check: Is the user logged in?
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['movie_id'])) {
    $movie_id = (int)$_GET['movie_id'];
    $user_id = $_SESSION['user_id']; // 3. Use the REAL user ID

    // 4. Remove from the user's watchlist items
    // Fixed table names to match your database (lowercase)
    $sql = "DELETE wi FROM watchlist_items wi
            JOIN watchlists w ON wi.watch_id = w.watch_id
            WHERE wi.movie_id = '$movie_id' AND w.user_id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: watchlist.php"); // Go back to the list
        exit();
    } else {
        echo "Error deleting: " . $conn->error;
    }
} else {
    // If they tried to access this file without a movie_id
    header("Location: watchlist.php");
    exit();
}
?>