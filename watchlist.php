<?php
// watchlist.php
session_start();
include 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// 2. Fetch the User's Watchlist Movies
$sql = "SELECT m.* FROM movies m
        JOIN watchlist_items wi ON m.movie_id = wi.movie_id
        JOIN watchlists w ON wi.watch_id = w.watch_id
        WHERE w.user_id = '$user_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Mango List</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Specific styles for Watchlist Page */

        .watchlist-title {
            text-align: left;       /* Top Left */
            font-size: 2.5rem;      /* Big Font */
            color: #d63031;         /* Mango Red/Orange tone */
            margin-top: 20px;
            margin-bottom: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .poster-link { display: block; width: 100%; height: 100%; }
        .poster-link img { width: 100%; height: 100%; object-fit: cover; }

        .movie-overlay { pointer-events: none; }
        .movie-overlay a, .movie-overlay button { pointer-events: auto; }

        .btn-details {
            display: inline-block; margin-bottom: 10px; color: #fab1a0; text-decoration: underline;
            font-size: 1rem; font-weight: bold;
        }
        .btn-details:hover { color: white; }

        .btn-remove {
            display: inline-block; width: auto; margin-top: 5px; padding: 8px 15px;
            background-color: #d63031; color: white; text-decoration: none; border-radius: 5px;
            font-size: 0.85rem; cursor: pointer;
        }
        .btn-remove:hover { background-color: #c0392b; }

        .empty-state {
            grid-column: span 3;
            text-align: center;
            padding: 50px;
            color: #ffeaa7;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    <header>
        <h1><a href="index.php">MANGO 🥭</a></h1>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="watchlist.php">My Watchlist</a>

            <span style="font-size: 1.2rem; color: #dfe6e9; margin-left: 20px; font-weight: 500; vertical-align: middle; letter-spacing: 0.5px;">
                Hi, <?php echo htmlspecialchars($user_name); ?>
            </span>

            <a href="logout.php" style="margin-left: 15px; color: #fab1a0; font-size: 1rem;">Logout</a>
        </nav>
    </header>

    <div class="container">

        <h1 class="watchlist-title">My Mango List 🥭</h1>

        <div class="movie-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="movie-card">

                        <a href="movie_details.php?id=<?php echo $row['movie_id']; ?>" class="poster-link">
                            <img src="<?php echo $row['poster_url']; ?>" alt="<?php echo $row['title']; ?>">
                        </a>

                        <div class="movie-overlay">
                            <h3>
                                <a href="movie_details.php?id=<?php echo $row['movie_id']; ?>" style="color: white; text-decoration: none;">
                                    <?php echo $row['title']; ?>
                                </a>
                            </h3>

                            <p>⭐ <?php echo $row['stars']; ?> | <?php echo $row['rating']; ?></p>

                            <a href="movie_details.php?id=<?php echo $row['movie_id']; ?>" class="btn-details">
                                View Details ➜
                            </a>
                            <br>

                            <p style="font-size: 0.9rem; margin-bottom: 15px; padding: 0 10px;">
                                <?php echo substr($row['description'], 0, 60) . '...'; ?>
                            </p>

                            <a href="add_wishlist.php?movie_id=<?php echo $row['movie_id']; ?>" class="btn-remove">
                                🗑 Remove
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Your list is empty.</p>
                    <p><a href="index.php" style="color: #fab1a0; text-decoration: underline;">Go add some movies!</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>