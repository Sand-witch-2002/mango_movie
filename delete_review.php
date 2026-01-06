<?php
// delete_review.php
session_start();
include 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id']) || !isset($_GET['rev_id'])) {
    header("Location: index.php");
    exit();
}

$rev_id = $conn->real_escape_string($_GET['rev_id']);
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role']; // 'admin' or 'consumer'

// 2. Check Ownership
// We need to know who wrote this review and which movie it belongs to (for redirection)
$sql = "SELECT user_id, movie_id FROM reviews WHERE rev_id = '$rev_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $owner_id = $row['user_id'];
    $movie_id = $row['movie_id'];

    // 3. Delete if Owner OR Admin
    if ($user_id == $owner_id || $user_role == 'admin') {
        $del_sql = "DELETE FROM reviews WHERE rev_id = '$rev_id'";
        $conn->query($del_sql);
    }

    // 4. Redirect back to the movie page
    header("Location: movie_details.php?id=" . $movie_id);
    exit();

} else {
    // Review didn't exist
    header("Location: index.php");
    exit();
}
?>