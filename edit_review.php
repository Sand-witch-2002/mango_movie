<?php
// edit_review.php
session_start();
include 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id']) || !isset($_GET['rev_id'])) {
    header("Location: login.php");
    exit();
}

$rev_id = $conn->real_escape_string($_GET['rev_id']);
$user_id = $_SESSION['user_id'];

// 2. Fetch the Review
// Ensure only the Owner can edit
$sql = "SELECT * FROM reviews WHERE rev_id = '$rev_id' AND user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Review not found or permission denied.";
    exit();
}

$review = $result->fetch_assoc();
$movie_id = $review['movie_id'];

// 3. Handle Update Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_rating = (int)$_POST['rating'];
    $new_text = $conn->real_escape_string($_POST['review_text']);

    $update_sql = "UPDATE reviews
                   SET rate_star = '$new_rating', review_text = '$new_text'
                   WHERE rev_id = '$rev_id'";

    if ($conn->query($update_sql)) {
        header("Location: movie_details.php?id=$movie_id");
        exit();
    } else {
        $error = "Error updating review.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Review - Mango Movies</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #2d3436; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .edit-container { background-color: #333; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        h2 { color: #e17055; text-align: center; margin-top: 0; }

        label { display: block; margin-top: 15px; margin-bottom: 5px; color: #fab1a0; }
        input[type="number"], textarea { width: 100%; padding: 10px; border-radius: 5px; border: none; background: #444; color: white; }
        textarea { height: 100px; resize: vertical; }

        .btn-save { background-color: #e17055; color: white; padding: 10px; width: 100%; border: none; border-radius: 5px; margin-top: 20px; cursor: pointer; font-size: 1rem; }
        .btn-save:hover { background-color: #d63031; }

        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #b2bec3; text-decoration: none; }
        .btn-cancel:hover { color: white; }
    </style>
</head>
<body>

    <div class="edit-container">
        <h2>Edit Your Review ✏️</h2>

        <form method="POST">
            <label>Rating (1-5 stars)</label>
            <input type="number" name="rating" min="1" max="5" value="<?php echo $review['rate_star']; ?>" required>

            <label>Review</label>
            <textarea name="review_text" required><?php echo htmlspecialchars($review['review_text']); ?></textarea>

            <button type="submit" class="btn-save">Save Changes</button>
            <a href="movie_details.php?id=<?php echo $movie_id; ?>" class="btn-cancel">Cancel</a>
        </form>
    </div>

</body>
</html>