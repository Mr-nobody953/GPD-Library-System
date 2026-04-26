<?php
session_start();

// THE BOUNCER: Only Admins allowed!
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

include 'db.php';

// --- HANDLE THE RETURN ACTION ---
if (isset($_POST['return_book'])) {
    $issue_id = new MongoDB\BSON\ObjectId($_POST['issue_id']);
    $book_id  = new MongoDB\BSON\ObjectId($_POST['book_id']);

    // 1. Mark the issue as Returned and add today's date
    $db->issues->updateOne(
        ['_id' => $issue_id],
        ['$set' => [
            'status' => 'Returned', 
            'return_date' => date('Y-m-d')
        ]]
    );

    // 2. Make the book Available again in the catalog
    $db->books->updateOne(
        ['_id' => $book_id],
        ['$set' => ['status' => 'Available']]
    );

    $message = "Book successfully returned to orbit!";
}

// --- FETCH ALL ACTIVE LOANS ---
// We only want to see books that are currently "Borrowed"
$active_issues = $db->issues->find(['status' => 'Borrowed']);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Manage Returns - Antigravity</title>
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
        <h2>🔄 Manage Active Loans</h2>
        <a href="admin_add_book.php" style="color: #6c5ce7; text-decoration: none;">&larr; Back to Add Books</a>
        <hr style="border: 0; border-top: 1px solid rgba(0,0,0,0.1); margin: 20px 0;">

        <?php if(isset($message)) echo "<p style='color: #00b894; text-align: center; font-weight: bold;'>$message</p>"; ?>

        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <tr style="border-bottom: 2px solid rgba(0,0,0,0.1);">
                <th style="padding: 10px;">Book Title</th>
                <th style="padding: 10px;">Student ID</th>
                <th style="padding: 10px;">Issue Date</th>
                <th style="padding: 10px;">Action</th>
            </tr>
            
            <?php 
            $has_issues = false;
            foreach ($active_issues as $issue): 
                $has_issues = true;
                // Fetch the book title manually since NoSQL doesn't use SQL JOINs
                $book = $db->books->findOne(['_id' => $issue['book_id']]);
            ?>
                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                    <td style="padding: 10px;"><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                    <td style="padding: 10px; font-size: 0.8em;"><?php echo $issue['user_id']; ?></td>
                    <td style="padding: 10px;"><?php echo $issue['issue_date']; ?></td>
                    <td style="padding: 10px;">
                        <form method="POST" style="margin: 0;">
                            <input type="hidden" name="issue_id" value="<?php echo $issue['_id']; ?>">
                            <input type="hidden" name="book_id" value="<?php echo $issue['book_id']; ?>">
                            <button type="submit" name="return_book" style="background: #e17055; padding: 8px; margin: 0;">Mark Returned</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <?php if(!$has_issues) echo "<p style='text-align: center; margin-top: 20px;'>No active loans. The library is fully stocked!</p>"; ?>
    </div>
    <footer class="site-footer">
        <p>© <?php echo date('Y'); ?> Antigravity Library System.</p>
        <p style="font-size: 0.8em;">Developed for College Prototype | Powered by <strong>PHP & MongoDB</strong></p>
    </footer>
</body>
</html>