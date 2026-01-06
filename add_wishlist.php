<?php
// add_wishlist.php
session_start();
include 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    // If not logged in, go to login page
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Validate Input
if (!isset($_GET['movie_id'])) {
    header("Location: index.php");
    exit();
}
$movie_id = (int)$_GET['movie_id'];

// 3. Find (or Create) the User's Watchlist
$w_query = $conn->query("SELECT watch_id FROM watchlists WHERE user_id = '$user_id'");

if ($w_query->num_rows > 0) {
    // List exists, get the ID
    $watch_id = $w_query->fetch_assoc()['watch_id'];
} else {
    // No list exists, create one
    $conn->query("INSERT INTO watchlists (user_id, name) VALUES ('$user_id', 'My Watchlist')");
    $watch_id = $conn->insert_id;
}

// 4. Toggle Logic (Add/Remove)
$check = $conn->query("SELECT * FROM watchlist_items WHERE watch_id = '$watch_id' AND movie_id = '$movie_id'");

if ($check->num_rows > 0) {
    // EXISTS -> DELETE IT
    $conn->query("DELETE FROM watchlist_items WHERE watch_id = '$watch_id' AND movie_id = '$movie_id'");
} else {
    // MISSING -> ADD IT
    $conn->query("INSERT INTO watchlist_items (watch_id, movie_id) VALUES ('$watch_id', '$movie_id')");
}

// 5. Smart Redirect
// This sends the user back to exactly where they came from (index or details)
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: index.php");
}
exit();
?>