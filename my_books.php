<?php
session_start();
include 'db.php';

// Protect the page: Only Students allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

$user_id_obj = new MongoDB\BSON\ObjectId($_SESSION['user_id']);

// --- QUERY 1: Active Books (Currently Reading) ---
// Find 'Borrowed' status, sort by newest issue_date (-1), limit to 10
$active_books = $db->issues->find(
    ['user_id' => $user_id_obj, 'status' => 'Borrowed'],
    ['sort' => ['issue_date' => -1], 'limit' => 10]
)->toArray(); // Convert to array so we can easily check if it's empty

// --- QUERY 2: Past History (Returned Books) ---
// Find 'Returned' status, sort by newest return_date (-1), limit to 10
$returned_books = $db->issues->find(
    ['user_id' => $user_id_obj, 'status' => 'Returned'],
    ['sort' => ['return_date' => -1], 'limit' => 10]
)->toArray();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>My Backpack - Antigravity</title>
    <style>
        .book-list-item {
            background: var(--bg-color);
            border: 1px solid var(--border-color);
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .book-list-item h4 {
            margin: 0 0 4px 0;
            color: var(--dark);
        }
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge.active { background: #dbeafe; color: var(--primary); border: 1px solid #bfdbfe; }
        .badge.returned { background: #f1f5f9; color: var(--text-muted); border: 1px solid var(--border-color); }
    </style>
</head>
<body>

    <header class="site-header">
        <a href="index.php" class="logo">📚 GPD Library</a>
        <div class="user-greeting">
            Welcome back, <strong style="color: var(--dark);"><?php echo htmlspecialchars($_SESSION['name']); ?></strong> 👋
        </div>
    </header>

    <div class="nav-bar">
        <span style="color: var(--success); font-weight: bold;">🎓 Student Portal:</span>
        <a href="index.php">📚 View Catalog</a>
        <a href="my_books.php" style="color: var(--dark); font-weight: 700;">🎒 My Backpack</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <div class="glass-card wide">
        
        <h2 style="color: var(--primary);">📖 Currently Reading</h2>
        <?php if (empty($active_books)): ?>
            <p style="color: var(--text-muted); padding: 20px 0; border-bottom: 2px solid var(--border-color);">Your backpack is currently empty. Go explore the catalog!</p>
        <?php else: ?>
            <div style="margin-bottom: 40px;">
                <?php foreach ($active_books as $issue): 
                    $book = $db->books->findOne(['_id' => $issue['book_id']]);
                ?>
                    <div class="book-list-item">
                        <div>
                            <h4><?php echo htmlspecialchars($book['title']); ?></h4>
                            <span style="font-size: 0.85em; color: var(--text-muted);">Issued on: <?php echo $issue['issue_date']; ?></span>
                        </div>
                        <span class="badge active">Active Loan</span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2 style="color: var(--text-muted); margin-top: 30px;">🕰️ Recent History (Last 10)</h2>
        <?php if (empty($returned_books)): ?>
            <p style="color: var(--text-muted);">You haven't returned any books yet.</p>
        <?php else: ?>
            <div>
                <?php foreach ($returned_books as $issue): 
                    $book = $db->books->findOne(['_id' => $issue['book_id']]);
                ?>
                    <div class="book-list-item" style="opacity: 0.8;">
                        <div>
                            <h4><?php echo htmlspecialchars($book['title']); ?></h4>
                            <span style="font-size: 0.85em; color: var(--text-muted);">Returned on: <?php echo $issue['return_date']; ?></span>
                        </div>
                        <span class="badge returned">Returned</span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

 <footer class="site-footer">
        <p>© <?php echo date('Y'); ?> GPD Library System.</p>
        
        <p style="font-size: 0.95em; color: var(--primary); margin: 8px 0;">
            🚀 Created with 💻 by <strong>[Ghanshyam]</strong>
        </p>

        <p style="font-size: 0.75em; opacity: 0.7;">Developed for College Prototype | Powered by PHP & MongoDB</p>
    </footer>

</body>
</html>