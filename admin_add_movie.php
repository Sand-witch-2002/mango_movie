<?php
// admin_add_movie.php
session_start();
include 'db.php';

// SECURITY
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $description = $conn->real_escape_string($_POST['description']);
    $poster = $conn->real_escape_string($_POST['poster_url']);
    $trailer = $conn->real_escape_string($_POST['trailer_url']);

    // GET THE CREATOR ID
    $creator_id = $_SESSION['user_id'];

    $sql = "INSERT INTO movies (title, rating, description, poster_url, trailer_url, stars, views, admin_id)
            VALUES ('$title', '$rating', '$description', '$poster', '$trailer', 0, 0, '$creator_id')";

    if ($conn->query($sql)) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Movie - Mango</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f1f2f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .form-container { width: 500px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 100%; padding: 15px; background-color: #0984e3; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2 style="margin-top:0;">⬆ Upload New Movie</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST">
            <label>Title</label>
            <input type="text" name="title" required>

            <label>Rating</label>
            <select name="rating">
                <option value="PG-13">PG-13</option>
                <option value="R">R</option>
                <option value="G">G</option>
            </select>

            <label>Poster URL</label>
            <input type="text" name="poster_url" required>

            <label>Trailer URL</label>
            <input type="text" name="trailer_url">

            <label>Description</label>
            <textarea name="description" rows="4" required></textarea>

            <button type="submit">Upload</button>
        </form>
        <a href="admin_dashboard.php" style="display:block; text-align:center; margin-top:15px; text-decoration:none; color:#333;">Cancel</a>
    </div>
</body>
</html>