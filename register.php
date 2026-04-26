<?php
session_start();
include 'db.php';

if (isset($_POST['register'])) {
    $usersCollection = $db->users;
    
    // Hash the password (never store plain text passwords!)
    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

 $insertResult = $usersCollection->insertOne([
        'name'     => $_POST['name'],
        'email'    => $_POST['email'],
        'password' => $hashed_password,
        'role'     => 'Student' // 🔒 SECURED: Hardcoded so no one can fake it!
    ]);

    $message = "Registration successful! You can now <a href='login.php'>Login</a>.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Register - Antigravity</title>
</head>
<body>
    <div class="glass-card">
        <h2>🚀 Join the Library</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>


           
            <button type="submit" name="register">Register</button>
        </form>
      <?php if(isset($message)) echo "<p style='color: var(--success); text-align: center; margin-top: 15px; font-weight: 500;'>$message</p>"; ?>

        <p style="text-align: center; margin-top: 20px; color: var(--text-muted); font-size: 0.95rem;">
            Already have an account? 
            <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Login here</a>
        </p>
</body>
</html>