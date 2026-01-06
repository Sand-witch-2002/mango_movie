<?php
// register.php
include 'db.php';
session_start(); // Start session to log them in automatically

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize Inputs
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // CHECKBOX: Is this user a Creator?
    $is_creator = isset($_POST['is_admin_check']);
    $role = $is_creator ? 'admin' : 'user'; // 'consumer' changed to 'user' to match our system

    // 2. Validation
    if ($password !== $confirm_password) {
        $message = "❌ Passwords do not match!";
    } else {
        // 3. Check if Email already exists
        $check_sql = "SELECT user_id FROM users WHERE email = '$email'";
        $result = $conn->query($check_sql);

        if ($result->num_rows > 0) {
            $message = "❌ Email is already registered!";
        } else {

            // --- NEW: VALIDATE MOVIE DATA (Only if Creator) ---
            $movie_error = false;
            if ($is_creator) {
                $m_title = $conn->real_escape_string($_POST['movie_title']);
                $m_poster = $conn->real_escape_string($_POST['movie_poster']);
                // Basic check: Title and Poster are required for creators
                if (empty($m_title) || empty($m_poster)) {
                    $message = "❌ Creators must upload a movie to register!";
                    $movie_error = true;
                }
            }
            // --------------------------------------------------

            if (!$movie_error) {
                // 4. Hash the Password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // 5. Insert into Users Table
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

                if ($stmt->execute()) {
                    $new_user_id = $conn->insert_id; // Get the ID of the new user

                    // 6. CREATE WATCHLIST (Keep this for everyone!)
                    $sql_watchlist = "INSERT INTO watchlists (user_id, name) VALUES ('$new_user_id', 'My Watchlist')";
                    $conn->query($sql_watchlist);

                    // 7. --- NEW: INSERT MOVIE (Only if Creator) ---
                    if ($is_creator) {
                        $m_desc = $conn->real_escape_string($_POST['movie_desc']);
                        $m_trailer = $conn->real_escape_string($_POST['movie_trailer']);
                        $m_rating = $conn->real_escape_string($_POST['movie_rating']);

                        // Insert movie linked to this new admin_id
                        $sql_movie = "INSERT INTO movies (title, description, poster_url, trailer_url, rating, stars, views, admin_id)
                                      VALUES ('$m_title', '$m_desc', '$m_poster', '$m_trailer', '$m_rating', 0, 0, '$new_user_id')";
                        $conn->query($sql_movie);
                    }
                    // ----------------------------------------------

                    // Auto-Login the user
                    $_SESSION['user_id'] = $new_user_id;
                    $_SESSION['role'] = $role;
                    $_SESSION['name'] = $name;

                    // Redirect based on role
                    if ($role == 'admin') {
                        header("Location: admin_dashboard.php");
                    } else {
                        header("Location: index.php");
                    }
                    exit();

                } else {
                    $message = "❌ Error: " . $conn->error;
                }
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Mango</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #dfe6e9; font-family: sans-serif; }
        .register-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }

        input, select, textarea { width: 100%; padding: 12px; margin: 8px 0; border: 2px solid #dfe6e9; border-radius: 5px; box-sizing: border-box; }

        .btn-register { width: 100%; padding: 12px; background: #0984e3; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 15px; }
        .btn-register:hover { background: #74b9ff; }

        .links { margin-top: 15px; font-size: 0.9rem; text-align: center; }
        .message { color: #d63031; font-weight: bold; margin-bottom: 10px; text-align: center; }

        /* TOGGLE STYLES */
        .toggle-box { background: #ffeaa7; padding: 10px; border-radius: 5px; margin: 15px 0; cursor: pointer; color: #d35400; font-weight: bold; }
        #movie-fields { display: none; border-top: 2px dashed #fab1a0; padding-top: 15px; margin-top: 10px; }
    </style>
    <script>
        function toggleAdmin() {
            var checkBox = document.getElementById("adminCheck");
            var movieSection = document.getElementById("movie-fields");
            if (checkBox.checked == true){
                movieSection.style.display = "block";
                document.getElementById("m_title").required = true;
                document.getElementById("m_poster").required = true;
            } else {
                movieSection.style.display = "none";
                document.getElementById("m_title").required = false;
                document.getElementById("m_poster").required = false;
            }
        }
    </script>
</head>
<body>
    <div class="register-container">
        <h2 style="color: #e17055; text-align: center;">🥭 Join Mango</h2>
        <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name (Username)" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <div class="toggle-box">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_admin_check" id="adminCheck" onclick="toggleAdmin()" style="width: 20px; height: 20px; margin: 0;">
                    I want to be a Creator
                </label>
            </div>

            <div id="movie-fields">
                <h3 style="margin-top:0; font-size: 1rem; color: #e17055;">🎬 Your First Movie</h3>
                <input type="text" name="movie_title" id="m_title" placeholder="Movie Title">

                <select name="movie_rating">
                    <option value="PG-13">PG-13</option>
                    <option value="G">G</option>
                    <option value="PG">PG</option>
                    <option value="R">R</option>
                </select>

                <input type="text" name="movie_poster" id="m_poster" placeholder="Poster URL (https://...)">
                <input type="text" name="movie_trailer" placeholder="Trailer URL">
                <textarea name="movie_desc" rows="3" placeholder="Description..."></textarea>
            </div>

            <button type="submit" class="btn-register">Create Account</button>
        </form>

        <div class="links">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
