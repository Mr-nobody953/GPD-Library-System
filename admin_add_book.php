<?php
session_start();

// If the user is NOT logged in OR is NOT an Admin, kick them out!
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';
// ... the rest of your existing admin_add_book.php code goes below here
?>
<?php
include 'db.php';

if (isset($_POST['add_book'])) {
    $insertResult = $booksCollection->insertOne([
        'title'    => $_POST['title'],
        'author'   => $_POST['author'],
        'isbn'     => $_POST['isbn'],
        'category' => $_POST['category'],
        'status'   => 'Available'
    ]);
    $message = "Book added successfully! ID: " . $insertResult->getInsertedId();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Book - Antigravity LMS</title>
</head>
<body>
<header class="site-header">
        <a href="index.php" class="logo">
            📚 GPD Library
        </a>
        
        <?php if(isset($_SESSION['name'])): ?>
            <div class="user-greeting">
                Welcome back, <strong style="color: var(--dark);"><?php echo htmlspecialchars($_SESSION['name']); ?></strong> 👋
            </div>
        <?php else: ?>
            <div class="user-greeting">
                Welcome, <strong>Guest</strong> 🌍
            </div>
        <?php endif; ?>
    </header>
<div class="nav-bar">
    <span style="color: var(--primary); font-weight: bold;">👨‍🚀 Admin Control:</span>
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="admin_add_book.php">➕ Add Book</a>
    <a href="admin_manage_issues.php">🔄 Manage Returns</a>
    <a href="index.php">📚 View Catalog</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>
    <div class="glass-card">
        <h2>🚀 Add New Book</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="text" name="isbn" placeholder="ISBN Number" required>
            <input type="text" name="category" placeholder="Category (e.g. Sci-Fi)" required>
            <button type="submit" name="add_book">Add to Library</button>
        </form>
        <?php if(isset($message)) echo "<p style='color: green;'>$message</p>"; ?>
    </div>
    <footer class="site-footer">
        <p>© <?php echo date('Y'); ?> Antigravity Library System.</p>
        <p style="font-size: 0.8em;">Developed for College Prototype | Powered by <strong>PHP & MongoDB</strong></p>
    </footer>
</body>
</html>