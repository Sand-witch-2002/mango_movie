<?php
// admin_dashboard.php
session_start();
include 'db.php';

// 1. CHECK ACCESS
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// 2. HANDLE MOVIE UPLOAD
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $desc  = $conn->real_escape_string($_POST['description']);
    $cast  = $conn->real_escape_string($_POST['cast']); // <--- NEW CAST FIELD
    $poster = $conn->real_escape_string($_POST['poster_url']);
    $rating = $conn->real_escape_string($_POST['rating']);
    $stars  = (float)$_POST['stars'];

    // Insert with admin_id
    $sql = "INSERT INTO movies (title, description, cast, poster_url, rating, stars, views, admin_id)
            VALUES ('$title', '$desc', '$cast', '$poster', '$rating', '$stars', 0, '$user_id')";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Movie uploaded successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}

// 3. DELETE ACTIONS
// Delete Movie
if (isset($_GET['delete_movie'])) {
    $del_id = (int)$_GET['delete_movie'];
    $conn->query("DELETE FROM movies WHERE movie_id = $del_id AND admin_id = '$user_id'");
    header("Location: admin_dashboard.php");
    exit();
}
// Delete Review (Moderation)
if (isset($_GET['delete_review'])) {
    $rev_id = (int)$_GET['delete_review'];
    // Only delete reviews belonging to movies OWNED by this admin
    $check_sql = "DELETE r FROM reviews r
                  JOIN movies m ON r.movie_id = m.movie_id
                  WHERE r.rev_id = $rev_id AND m.admin_id = '$user_id'";
    $conn->query($check_sql);
    header("Location: admin_dashboard.php");
    exit();
}

// 4. GET STATS
$count_sql = "SELECT COUNT(*) as total FROM movies WHERE admin_id = '$user_id'";
$my_movies_count = $conn->query($count_sql)->fetch_assoc()['total'];

$view_sql = "SELECT SUM(views) as total_views FROM movies WHERE admin_id = '$user_id'";
$total_views = $conn->query($view_sql)->fetch_assoc()['total_views'];
if(!$total_views) $total_views = 0;

// 5. GET DATA LISTS
// My Movies
$my_movies = $conn->query("SELECT * FROM movies WHERE admin_id = '$user_id' ORDER BY movie_id DESC");

// My Reviews (Reviews on MY movies)
$reviews_sql = "SELECT r.*, m.title, u.name as reviewer_name
                FROM reviews r
                JOIN movies m ON r.movie_id = m.movie_id
                JOIN users u ON r.user_id = u.user_id
                WHERE m.admin_id = '$user_id'
                ORDER BY r.created_at DESC LIMIT 10";
$recent_reviews = $conn->query($reviews_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Creator Studio - Mango</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #f5f6fa; color: #2d3436; }
        .dashboard-container { max-width: 1100px; margin: 40px auto; padding: 20px; }

        .nav-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav-top a { text-decoration: none; color: #e17055; font-weight: bold; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h2 { margin: 0; font-size: 2.5rem; color: #e17055; }
        .stat-card p { margin: 5px 0 0; color: #636e72; font-weight: bold; }

        /* Forms & Tables */
        .panel { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .panel h3 { margin-top: 0; border-bottom: 2px solid #dfe6e9; padding-bottom: 10px; color: #2d3436; }

        .form-row { display: flex; gap: 15px; margin-bottom: 15px; }
        .form-group { flex: 1; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: 10px; border: 1px solid #dfe6e9; border-radius: 5px; box-sizing: border-box;
        }

        .btn-upload { background-color: #0984e3; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-size: 1rem; width: 100%; font-weight: bold; }
        .btn-upload:hover { background-color: #74b9ff; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #dfe6e9; }
        th { background-color: #f1f2f6; color: #636e72; }

        .btn-delete { color: #d63031; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        .star-gold { color: #f1c40f; }
    </style>
</head>
<body>

<div class="dashboard-container">

    <div class="nav-top">
        <h1>⚙ Creator Studio</h1>
        <div>
            <span>Welcome, <b><?php echo $_SESSION['name']; ?></b></span>
            <span style="margin: 0 10px;">|</span>
            <a href="index.php">➜ Main Site</a>
            <span style="margin: 0 10px;">|</span>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h2><?php echo $my_movies_count; ?></h2>
            <p>My Movies</p>
        </div>
        <div class="stat-card">
            <h2><?php echo $total_views; ?></h2>
            <p>Total Views</p>
        </div>
    </div>

    <div class="panel">
        <h3>+ Upload New Movie</h3>

        <?php if($message): ?>
            <p style="background: #fab1a0; padding: 10px; border-radius: 5px; color: #d63031; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="admin_dashboard.php">
            <div class="form-row">
                <div class="form-group" style="flex: 2;">
                    <label>Movie Title</label>
                    <input type="text" name="title" required placeholder="e.g. Inception">
                </div>
                <div class="form-group">
                    <label>Rating</label>
                    <select name="rating">
                        <option>G</option>
                        <option>PG</option>
                        <option>PG-13</option>
                        <option>R</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Stars (0-10)</label>
                    <input type="number" name="stars" step="0.1" min="0" max="10" value="8.0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Poster Image URL</label>
                    <input type="text" name="poster_url" required placeholder="https://...">
                </div>
                <div class="form-group">
                    <label>Cast / Starring (Comma separated)</label>
                    <input type="text" name="cast" placeholder="Leonardo DiCaprio, Elliot Page, Tom Hardy">
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" required placeholder="Movie plot..."></textarea>
            </div>

            <button type="submit" class="btn-upload">Upload Movie</button>
        </form>
    </div>

    <div class="panel">
        <h3>💬 Latest Reviews on Your Movies</h3>
        <table>
            <thead>
                <tr>
                    <th>Movie</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if($recent_reviews->num_rows > 0): ?>
                    <?php while($r = $recent_reviews->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight:bold; color: #0984e3;"><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo htmlspecialchars($r['reviewer_name']); ?></td>
                        <td class="star-gold"><?php echo str_repeat("⭐", $r['rate_star']); ?></td>
                        <td><?php echo htmlspecialchars(substr($r['review_text'], 0, 50)); ?>...</td>
                        <td style="font-size: 0.8rem; color: #636e72;"><?php echo $r['created_at']; ?></td>
                        <td>
                            <a href="admin_dashboard.php?delete_review=<?php echo $r['rev_id']; ?>" class="btn-delete" onclick="return confirm('Delete this review?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">No reviews yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h3>📂 Manage Your Movies</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Views</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($my_movies->num_rows > 0): ?>
                    <?php while($m = $my_movies->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $m['movie_id']; ?></td>
                        <td><?php echo htmlspecialchars($m['title']); ?></td>
                        <td><?php echo $m['views']; ?></td>
                        <td>
                            <a href="movie_details.php?id=<?php echo $m['movie_id']; ?>" target="_blank" style="margin-right: 10px; text-decoration: none;">View</a>
                            <a href="admin_dashboard.php?delete_movie=<?php echo $m['movie_id']; ?>" class="btn-delete" onclick="return confirm('Delete this movie?');">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No movies uploaded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>