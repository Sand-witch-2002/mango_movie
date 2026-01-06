<?php
// login.php
include 'db.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $pass = $_POST['password'];

    // Find the user by email
    $sql = "SELECT * FROM Users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Check if the password matches the encrypted one
        if (password_verify($pass, $user['password'])) {
            // ✅ SUCCESS! Save user info in the session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role']; // 'consumer' or 'admin'

            header("Location: index.php"); // Go to Home Page
            exit();
        } else {
            $error = "❌ Wrong password.";
        }
    } else {
        $error = "❌ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Mango</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; flex-direction: column; }
        .auth-box { background: white; padding: 40px; width: 350px; border-radius: 10px; text-align: center; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn-auth { width: 100%; padding: 10px; background: #6c5ce7; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-auth:hover { background: #5849c2; }
    </style>
</head>
<body>

<div class="auth-box">
    <h2>🥭 Welcome Back</h2>
    <?php if($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-auth">Log In</button>
    </form>

    <p><small>New here? <a href="register.php">Create Account</a></small></p>
    <p><small><a href="index.php">Back to Home</a></small></p>
</div>

</body>
</html>