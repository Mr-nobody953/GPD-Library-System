<?php
// Line 2 MUST be session_start!
session_start(); 
include 'db.php';


// Check if a search query exists
$search = $_GET['search'] ?? '';
// ... the rest of your code continues below
$query = [];

if (!empty($search)) {
    // NoSQL Regex Search: 'i' means case-insensitive
    $query = [
        'title' => new MongoDB\BSON\Regex($search, 'i')
    ];
}

$books = $booksCollection->find($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <title>Library Catalog - Antigravity</title>
    <style>
        .catalog-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 40px;
            width: 90%;
        }
        .book-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 20px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .book-card:hover {
            transform: translateY(-15px); /* The Antigravity Lift */
            box-shadow: 0 20px 50px rgba(108, 92, 231, 0.3);
            background: rgba(255, 255, 255, 0.4);
        }
        .search-container {
            margin-top: 50px;
            width: 100%;
            max-width: 600px;
        }
    </style>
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
<?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?>
        <div class="nav-bar">
            <span style="color: var(--primary); font-weight: bold;">👨‍🚀 Admin Control:</span>
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="admin_add_book.php">➕ Add Book</a>
            <a href="admin_manage_issues.php">🔄 Manage Returns</a>
            <a href="index.php">📚 View Catalog</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
      
        </div>

    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'Student'): ?>
        <div class="nav-bar">
            <span style="color: var(--success); font-weight: bold;">🎓 Student Portal:</span>
            <a href="index.php">📚 View Catalog</a>
            <a href="my_books.php">🎒 My Backpack</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>

    <?php else: ?>
        <div class="nav-bar" style="justify-content: flex-end;">
            <a href="login.php" style="background: var(--primary); color: white;">🔑 Login</a>
            <a href="register.php" style="background: var(--success); color: white;">📝 Register</a>
        </div>
    <?php endif; ?>
    <div class="search-container">
        <h1 style="text-align: center; color: #2d3436;">📚 Floating Library</h1>
        <form method="GET">
            <input type="text" name="search" placeholder="Search by title..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search Space</button>
        </form>
       
    </div>

    <div class="catalog-container">
        <?php foreach ($books as $book): ?>
            <div class="book-card">
                <div style="font-size: 50px;">📖</div>
                <h3><?php echo $book['title']; ?></h3>
                <p><strong>Author:</strong> <?php echo $book['author']; ?></p>
                <p style="font-size: 0.8em; color: #636e72;"><?php echo $book['category']; ?></p>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Student'): ?>
    <form action="borrow.php" method="POST">
        <input type="hidden" name="book_id" value="<?php echo $book['_id']; ?>">
        <button type="submit" name="borrow" style="margin-top: 10px; background: #00b894;">Borrow Book</button>
    </form>
<?php elseif (!isset($_SESSION['role'])): ?>
    <p style="font-size: 0.8em; color: #d63031;"><a href="login.php">Login to borrow</a></p>
<?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<footer class="site-footer">
        <p>© <?php echo date('Y'); ?> GPD Library System.</p>
        
        <p style="font-size: 0.95em; color: var(--primary); margin: 8px 0;">
            🚀 Created with 💻 by <strong>[Ghanshyam]</strong>
        </p>

        <p style="font-size: 0.75em; opacity: 0.7;">Developed for College Prototype | Powered by PHP & MongoDB</p>
    </footer>

</script>
</body>
</html>