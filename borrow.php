<?php
session_start();
include 'db.php';

// Only logged-in students can borrow
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['borrow'])) {
    $book_id = $_POST['book_id'];
    $user_id = $_SESSION['user_id'];
    
    $issuesCollection = $db->issues;
    $booksCollection = $db->books;

    // --- 🛡️ THE NEW SECURITY CHECKPOINT ---
    // Check if this specific student already has this specific book actively borrowed
    $existing_loan = $issuesCollection->findOne([
        'book_id' => new MongoDB\BSON\ObjectId($book_id),
        'user_id' => new MongoDB\BSON\ObjectId($user_id),
        'status'  => 'Borrowed'
    ]);

    // If a record is found, they already have the book!
    if ($existing_loan) {
        // Stop the script and send them straight to their backpack
        header("Location: my_books.php");
        exit();
    }
    // --------------------------------------

    // If they pass the check, proceed with the borrowing engine:
    // 1. Record the transaction in the 'issues' collection
    $issuesCollection->insertOne([
        'book_id'    => new MongoDB\BSON\ObjectId($book_id),
        'user_id'    => new MongoDB\BSON\ObjectId($user_id),
        'issue_date' => date('Y-m-d'),
        'status'     => 'Borrowed'
    ]);

    // 2. Update the book's status so no one else can borrow it right now
    $booksCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($book_id)],
        ['$set' => ['status' => 'Issued']]
    );

    // Redirect to their dashboard
    header("Location: my_books.php");
    exit();
}
?>