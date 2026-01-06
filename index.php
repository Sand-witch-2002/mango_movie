<?php
// index.php
session_start();
include 'db.php';

// --- 1. SETUP USER STATE ---
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;
$user_name = $is_logged_in ? $_SESSION['name'] : 'Guest';
$user_role = $is_logged_in ? $_SESSION['role'] : '';

// Initialize variables
$my_count = 0;
$saved_movies = [];

// --- 2. GET WATCHLIST DATA (If logged in) ---
if ($is_logged_in) {
    // A. Get Count
    $count_sql = "SELECT COUNT(*) as count FROM watchlist_items wi JOIN watchlists w ON wi.watch_id = w.watch_id WHERE w.user_id = '$user_id'";
    $res_count = $conn->query($count_sql);
    if ($res_count) $my_count = $res_count->fetch_assoc()['count'];

    // B. Get Saved IDs
    $list_sql = "SELECT wi.movie_id FROM watchlist_items wi JOIN watchlists w ON wi.watch_id = w.watch_id WHERE w.user_id = '$user_id'";
    $res_list = $conn->query($list_sql);
    if ($res_list) {
        while($row = $res_list->fetch_assoc()) {
            $saved_movies[] = $row['movie_id'];
        }
    }
}

// --- 3. FETCH TRENDING MOVIES (Top 3 by Views) ---
$trending_sql = "SELECT * FROM movies ORDER BY views DESC LIMIT 3";
$trending_res = $conn->query($trending_sql);

// --- 4. SEARCH & PAGINATION ---
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";
$where = $search ? "WHERE title LIKE '%$search%'" : "";

$per_page = 6;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$total_sql = "SELECT COUNT(*) as count FROM movies $where";
$total_res = $conn->query($total_sql);
$total = ($total_res) ? $total_res->fetch_assoc()['count'] : 0;
$pages = ceil($total / $per_page);

$sql = "SELECT * FROM movies $where LIMIT $offset, $per_page";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mango Movies</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* --- CAROUSEL STYLES --- */
        .trending-section {
            max-width: 1000px;
            margin: 20px auto;
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
            background: #000; /* Black background for the sides */
        }

        /* Slides container - Increased height for full poster visibility */
        .slides-container { position: relative; height: 500px; }

        .mySlides {
            display: none;
            width: 100%;
            height: 100%;
            animation: fade 1.5s;
        }

        .mySlides img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* KEY FIX: Ensures full poster is seen (no cropping) */
            object-position: center;
            opacity: 0.9;
        }
        .mySlides img:hover { opacity: 1; }

        /* Gradient Overlay & Text */
        .slide-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            /* Darker gradient for better text readability */
            background: linear-gradient(to top, rgba(0,0,0,1) 0%, rgba(0,0,0,0.6) 50%, rgba(0,0,0,0) 100%);
            padding: 40px 20px 20px 20px;
            color: white;
            box-sizing: border-box;
            text-align: center; /* Center text since poster is centered */
            pointer-events: none;
        }
        .slide-caption h2 { margin: 0; font-size: 2.2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.8); color: #fab1a0; }
        .slide-caption p { margin: 5px 0 0; color: #dfe6e9; font-weight: normal; }

        .trending-badge {
            position: absolute; top: 20px; left: 20px;
            background: #e17055; color: white; padding: 5px 15px;
            font-weight: bold; border-radius: 20px; z-index: 10;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        /* Animation */
        @keyframes fade {
            from {opacity: .4}
            to {opacity: 1}
        }

        /* Existing Styles */
        .poster-link { display: block; width: 100%; height: 100%; }
        .poster-link img { width: 100%; height: 100%; object-fit: cover; }
        .movie-overlay { pointer-events: none; }
        .movie-overlay a, .movie-overlay button { pointer-events: auto; }
        .btn-wishlist {
            display: inline-block; width: auto; margin-top: 10px; padding: 10px 20px;
            background-color: #e17055; color: white; text-decoration: none; border-radius: 5px;
            font-size: 0.9rem; cursor: pointer;
        }
        .btn-wishlist:hover { background-color: #d63031; }
        .saved-badge {
            position: absolute; top: 10px; right: 10px; background-color: rgba(0,0,0,0.7);
            color: #e17055; padding: 5px 10px; border-radius: 20px; font-weight: bold; z-index: 10;
        }
        .btn-details {
            display: inline-block; margin-bottom: 15px; color: #fab1a0; text-decoration: underline;
            font-size: 1.1rem; font-weight: bold;
        }
        .btn-details:hover { color: white; }
        .auth-buttons a {
            background: #fff; color: #e17055; padding: 5px 10px; border-radius: 5px;
            text-decoration: none; margin-left: 10px; font-weight: bold;
        }
        .user-welcome { color: #ffeaa7; margin-left: 15px; font-weight: bold; }
    </style>
</head>
<body>

    <header>
        <h1><a href="index.php">MANGO 🥭</a></h1>

        <form class="search-bar" action="index.php" method="GET">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>

        <nav class="nav-links">
            <a href="index.php">Home</a>

            <?php if ($is_logged_in): ?>
                <a href="watchlist.php">My Watchlist (<?php echo $my_count; ?>)</a>
                <?php if($user_role == 'admin') { echo '<a href="admin_dashboard.php">⚙ Admin</a>'; } ?>
                <span class="user-welcome">Hi, <?php echo htmlspecialchars($user_name); ?></span>
                <a href="logout.php" style="margin-left: 10px; color: #fab1a0;">Logout</a>
            <?php else: ?>
                <span class="auth-buttons">
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </span>
            <?php endif; ?>
        </nav>
    </header>

    <?php if (!$search && $page == 1 && $trending_res->num_rows > 0): ?>
        <div class="trending-section">
            <div class="slides-container">
                <?php
                    $rank = 1;
                    while($trend = $trending_res->fetch_assoc()):
                ?>
                    <div class="mySlides">
                        <div class="trending-badge">🔥 Trending #<?php echo $rank++; ?></div>
                        <a href="movie_details.php?id=<?php echo $trend['movie_id']; ?>">
                            <img src="<?php echo $trend['poster_url']; ?>" alt="<?php echo $trend['title']; ?>">
                            <div class="slide-caption">
                                <h2><?php echo $trend['title']; ?></h2>
                                <p>👁 <?php echo $trend['views']; ?> Views | ⭐ <?php echo $trend['stars']; ?> Rating</p>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">

        <h2 style="color: #636e72; border-bottom: 2px solid #dfe6e9; padding-bottom: 10px;">
            <?php echo $search ? "Search Results" : "Latest Movies"; ?>
        </h2>

        <div class="movie-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <?php
                        $is_saved = $is_logged_in && in_array($row['movie_id'], $saved_movies);
                    ?>

                    <div class="movie-card">
                        <?php if ($is_saved): ?>
                            <div class="saved-badge">Saved</div>
                        <?php endif; ?>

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

                            <p style="font-size: 0.9rem; margin-bottom: 20px; padding: 0 10px;">
                                <?php echo substr($row['description'], 0, 80) . '...'; ?>
                            </p>

                            <?php if ($is_saved): ?>
                                <a href="add_wishlist.php?movie_id=<?php echo $row['movie_id']; ?>"
                                   class="btn-wishlist"
                                   style="background-color: #d63031;">
                                   - Remove
                                </a>
                            <?php else: ?>
                                <a href="add_wishlist.php?movie_id=<?php echo $row['movie_id']; ?>&page=<?php echo $page; ?>&search=<?php echo urlencode($search); ?>" class="btn-wishlist">
                                    + Add to Wishlist
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: span 3; text-align: center;">
                    <p>No movies found.</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($pages > 1): ?>
        <div class="pagination">
            <?php if($page > 1): ?>
                <a href="index.php?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>" class="page-btn">Previous</a>
            <?php endif; ?>

            <?php for($i = 1; $i <= $pages; $i++): ?>
                <a href="index.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>"
                   class="page-btn"
                   style="<?php echo ($i == $page) ? 'background-color:#e17055; color:white;' : ''; ?>">
                   <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if($page < $pages): ?>
                <a href="index.php?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>" class="page-btn">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>

    <script>
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let i;
            let slides = document.getElementsByClassName("mySlides");

            // If database is empty, stop
            if (slides.length === 0) return;

            // Hide all slides
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }

            // Increment index
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}

            // Show current slide
            slides[slideIndex-1].style.display = "block";

            // Run again after 3.5 seconds
            setTimeout(showSlides, 3500);
        }
    </script>

</body>
</html>