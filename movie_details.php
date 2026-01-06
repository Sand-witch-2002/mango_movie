<?php
// movie_details.php
session_start();
include 'db.php';

// 1. CHECK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// 2. GET MOVIE ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$movie_id = (int)$_GET['id'];

// --- INCREMENT VIEW COUNTER ---
$conn->query("UPDATE movies SET views = views + 1 WHERE movie_id = '$movie_id'");

// --- A. HANDLE REVIEW SUBMISSION ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review_text'])) {
    $rating = (int)$_POST['rating'];
    $text = $conn->real_escape_string($_POST['review_text']);

    $sql_insert = "INSERT INTO reviews (user_id, movie_id, rate_star, review_text)
                   VALUES ('$user_id', '$movie_id', '$rating', '$text')";

    if($conn->query($sql_insert)) {
        // Update Average Rating
        $sql_avg = "SELECT AVG(rate_star) as avg_star FROM reviews WHERE movie_id = '$movie_id'";
        $res_avg = $conn->query($sql_avg);
        if ($res_avg) {
            $avg_data = $res_avg->fetch_assoc();
            $new_avg = round($avg_data['avg_star'] ?? 0, 1);
            $conn->query("UPDATE movies SET stars = '$new_avg' WHERE movie_id = '$movie_id'");
        }
        header("Location: movie_details.php?id=$movie_id");
        exit();
    }
}

// --- B. FETCH DATA ---

// 1. Movie Details
$sql = "SELECT * FROM movies WHERE movie_id = '$movie_id'";
$result = $conn->query($sql);
if ($result->num_rows == 0) { die("Movie not found."); }
$movie = $result->fetch_assoc();

// --- [NEW] PROCESS CAST DATA ---
// We explode the string "Name 1, Name 2" into an array
$cast_list = [];
if (!empty($movie['cast'])) {
    $cast_list = explode(',', $movie['cast']);
}

// 2. Watchlist Check
$is_saved = false;
$w_check = $conn->query("SELECT * FROM watchlist_items wi
                         JOIN watchlists w ON wi.watch_id = w.watch_id
                         WHERE w.user_id = '$user_id' AND wi.movie_id = '$movie_id'");
if ($w_check->num_rows > 0) { $is_saved = true; }

// 3. Watchlist Count
$count_sql = "SELECT COUNT(*) as count FROM watchlist_items wi
              JOIN watchlists w ON wi.watch_id = w.watch_id
              WHERE w.user_id = '$user_id'";
$res_count = $conn->query($count_sql);
$my_count = ($res_count) ? $res_count->fetch_assoc()['count'] : 0;

// 4. Streaming Sources
$sql_sources = "SELECT * FROM movie_sources WHERE movie_id = '$movie_id'";
$sources_result = $conn->query($sql_sources);

// 5. Reviews
$sql_reviews = "SELECT r.rev_id, r.user_id, r.rate_star, r.review_text, r.created_at, u.name as user_name
                FROM reviews r
                JOIN users u ON r.user_id = u.user_id
                WHERE r.movie_id = '$movie_id'
                ORDER BY r.created_at DESC";
$reviews_result = $conn->query($sql_reviews);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $movie['title']; ?> - Mango Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS STYLES */
        .details-header { display: flex; gap: 40px; margin-bottom: 40px; }
        .details-poster { width: 300px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .details-info { flex: 1; }
        .trailer-box iframe { width: 100%; height: 350px; border-radius: 10px; border: none; }

        /* NEW PILL SHAPE BUTTONS FOR CAST */
        .cast-container { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; margin-bottom: 20px; }
        .actor-badge {
            display: inline-block;
            background: #e17055;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Review Styles */
        .review-section { margin-top: 50px; background: white; padding: 30px; border-radius: 15px; color: #333; }
        .review-card { border-bottom: 1px solid #eee; padding: 15px 0; }
        .review-header { display: flex; justify-content: space-between; font-weight: bold; align-items: center; }
        .star-gold { color: #f1c40f; }

        /* Buttons */
        .btn-action { display: inline-block; padding: 5px 12px; border-radius: 5px; text-decoration: none; color: white !important; font-size: 0.8rem; margin-left: 8px; font-weight: bold; text-transform: uppercase; }
        .btn-edit { background-color: #00b894; }
        .btn-delete { background-color: #d63031; }

        .btn-submit { background-color: #6c5ce7; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; font-weight: bold; }
        .btn-submit:hover { background-color: #5849c2; }

        .review-form textarea { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 10px; min-height: 80px; margin-top: 10px; }

        /* Streaming Buttons */
        .streaming-section { margin: 20px 0; padding: 15px; background: #f1f2f6; border-radius: 10px; color: #333; }
        .btn-stream { display: inline-block; padding: 8px 15px; margin: 5px 5px 0 0; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 0.9rem; transition: transform 0.2s; }
        .btn-stream:hover { transform: scale(1.05); }
        .Netflix { background-color: #E50914; }
        .Amazon-Prime { background-color: #00A8E1; }
        .Disney- { background-color: #113CCF; }
        .Hulu { background-color: #1CE783; color: black !important; }
        .HBO-Max { background-color: #7E5EE4; }
        .default-plat { background-color: #2d3436; }

        /* Watchlist Button Style */
        .btn-watchlist-toggle {
            display: inline-block; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 1rem; color: white;
        }
    </style>
</head>
<body>

<header>
    <h1><a href="index.php">MANGO 🥭</a></h1>
    <nav class="nav-links">
        <a href="index.php">⬅ Back to Home</a>
        <a href="watchlist.php">My Watchlist (<?php echo $my_count; ?>)</a>

        <span style="font-size: 1.2rem; color: #dfe6e9; margin-left: 20px; font-weight: 500; vertical-align: middle; letter-spacing: 0.5px;">
            Hi, <?php echo htmlspecialchars($user_name); ?>
        </span>
    </nav>
</header>

<div class="container">

    <div class="details-header">
        <img src="<?php echo $movie['poster_url']; ?>" class="details-poster">

        <div class="details-info">
            <h2 style="font-size: 2.5rem; margin-top: 0;"><?php echo $movie['title']; ?></h2>
            <p><strong>Rating:</strong> <?php echo $movie['rating']; ?> | <strong>Stars:</strong> ⭐ <?php echo $movie['stars']; ?></p>

            <div style="margin-bottom: 20px;">
                <?php if ($is_saved): ?>
                    <a href="add_wishlist.php?movie_id=<?php echo $movie_id; ?>"
                       class="btn-watchlist-toggle"
                       style="background-color: #d63031;">
                       💔 Remove from Watchlist
                    </a>
                <?php else: ?>
                    <a href="add_wishlist.php?movie_id=<?php echo $movie_id; ?>"
                       class="btn-watchlist-toggle"
                       style="background-color: #0984e3;">
                       ❤ Add to Watchlist
                    </a>
                <?php endif; ?>
            </div>

            <div class="streaming-section">
                <h3 style="margin-top:0;">📺 Where to Watch:</h3>
                <?php if($sources_result && $sources_result->num_rows > 0) { ?>
                    <?php while($source = $sources_result->fetch_assoc()) {
                        $css_class = str_replace(['+', ' '], ['-', '-'], $source['platform_name']);
                    ?>
                        <a href="<?php echo $source['url']; ?>" target="_blank"
                           class="btn-stream <?php echo $css_class; ?> default-plat">
                           ▶ <?php echo $source['platform_name']; ?>
                        </a>
                    <?php } ?>
                <?php } else { ?>
                    <p style="font-style: italic; color: #666;">Streaming information not available yet.</p>
                <?php } ?>
            </div>

            <p><?php echo $movie['description']; ?></p>

            <h3>Starring:</h3>
            <div class="cast-container">
                <?php
                if(!empty($cast_list)) {
                    foreach($cast_list as $actor) {
                        // Trim removes spaces, htmlspecialchars prevents code injection
                        echo '<span class="actor-badge">' . htmlspecialchars(trim($actor)) . '</span>';
                    }
                } else {
                    echo '<p>Cast info unavailable.</p>';
                }
                ?>
            </div>

            <br>
            <div class="trailer-box">
                <?php if($movie['trailer_url']) { ?>
                    <iframe src="<?php echo $movie['trailer_url']; ?>" allowfullscreen></iframe>
                <?php } else { ?>
                    <p>No trailer available.</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="review-section">
        <h3>User Reviews & Feelings 💭</h3>
        <form class="review-form" method="POST">
            <label><strong>Leave a Review:</strong></label><br>
            <select name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                <option value="4">⭐⭐⭐⭐ (4)</option>
                <option value="3">⭐⭐⭐ (3)</option>
                <option value="2">⭐⭐ (2)</option>
                <option value="1">⭐ (1)</option>
            </select>
            <textarea name="review_text" placeholder="How did this movie make you feel?" required></textarea>
            <button type="submit" class="btn-submit">Post Review</button>
        </form>
        <hr style="margin: 30px 0;">
        <?php
        if ($reviews_result->num_rows > 0) {
            while($rev = $reviews_result->fetch_assoc()) {
                $is_owner = ($rev['user_id'] == $user_id);
                $is_admin = ($user_role == 'admin');
        ?>
                <div class="review-card">
                    <div class="review-header">
                        <div>
                            <span><?php echo htmlspecialchars($rev['user_name']); ?></span>
                            <?php if ($is_owner || $is_admin) { ?>
                                <span style="margin-left: 5px;">
                                    <?php if($is_owner): ?>
                                        <a href="edit_review.php?rev_id=<?php echo $rev['rev_id']; ?>" class="btn-action btn-edit">Edit</a>
                                    <?php endif; ?>
                                    <a href="delete_review.php?rev_id=<?php echo $rev['rev_id']; ?>"
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this review?');">Delete</a>
                                </span>
                            <?php } ?>
                        </div>
                        <span class="star-gold">
                            <?php echo str_repeat("⭐", $rev['rate_star']); ?>
                        </span>
                    </div>
                    <p><em>"<?php echo htmlspecialchars($rev['review_text']); ?>"</em></p>
                    <small style="color: #777;"><?php echo $rev['created_at']; ?></small>
                </div>
        <?php
            }
        } else {
            echo '<p>No reviews yet.</p>';
        }
        ?>
    </div>

</div>
</body>
</html>