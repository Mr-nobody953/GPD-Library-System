<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $usersCollection = $db->users;
    
    // Find the user by email
    $user = $usersCollection->findOne(['email' => $_POST['email']]);

    // Verify user exists AND password matches
    if ($user && password_verify($_POST['password'], $user['password'])) {
        // Start the session variables
        $_SESSION['user_id'] = (string)$user['_id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];

        // Redirect based on role
        if ($user['role'] == 'Admin') {
           header("Location: admin_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Invalid email or password. Are you floating lost?";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Login - Antigravity</title>
</head>
<body>
    <div class="glass-card">
        <h2>🔑 Login Access</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
     <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Enter</button>
        </form>
        <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>$error</p>"; ?>
        <p style="text-align: center; font-size: 0.9em;">Need an account? <a href="register.php">Register here</a>.</p>
    </div>
</body>
</html>