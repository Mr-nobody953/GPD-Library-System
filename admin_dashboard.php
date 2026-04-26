<?php
session_start();

// THE BOUNCER: Only Admins allowed!
// Temporarily force it to lowercase for the check to see if this is the bug
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}
include 'db.php';

// --- FETCH DASHBOARD STATS ---
$total_books = $db->books->countDocuments([]);
$total_students = $db->users->countDocuments(['role' => 'Student']);
$active_loans = $db->issues->countDocuments(['status' => 'Borrowed']);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard - Antigravity</title>
    <style>
        .stats-container {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .stat-card {
            flex: 1;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-10px); /* Antigravity hover */
        }
        .stat-number {
            font-size: 3em;
            font-weight: bold;
            color: #6c5ce7;
            margin: 10px 0;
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
  <div class="nav-bar">
    <span style="color: var(--primary); font-weight: bold;">👨‍🚀 Admin Control:</span>
    <a href="admin_dashboard.php">📊 Dashboard</a>
    <a href="admin_add_book.php">➕ Add Book</a>
    <a href="admin_manage_issues.php">🔄 Manage Returns</a>
    <a href="index.php">📚 View Catalog</a>
    <a href="logout.php" class="logout">🚪 Logout</a>

</div>

    <div class="glass-card" style="width: 800px;">
        <h2>🛰️ Command Center</h2>
        <p style="color: #636e72;">Welcome back, <?php echo $_SESSION['name']; ?>. Here is your library at a glance.</p>
        
        <div class="stats-container">
            <div class="stat-card">
                <h3>Total Books</h3>
                <div class="stat-number"><?php echo $total_books; ?></div>
            </div>
            <div class="stat-card">
                <h3>Active Students</h3>
                <div class="stat-number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card">
                <h3>Books on Loan</h3>
                <div class="stat-number"><?php echo $active_loans; ?></div>
            </div>
        </div>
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