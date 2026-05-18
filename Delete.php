<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'config/config_db.php';

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    // Retrieve info before deleting so we have details for the log
    $stmtFetch = $pdo->prepare("SELECT b.title, a.name FROM books b JOIN authors a ON b.author_id = a.author_id WHERE b.book_id = ?");
    $stmtFetch->execute([$book_id]);
    $targetData = $stmtFetch->fetch();

    if ($targetData) {
        // Execute operational erasure cleanly
        $stmtDelete = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
        $stmtDelete->execute([$book_id]);

        // Construct clear record logs identifying what was deleted
        $detailsText = "Deleted Child Book: '{$targetData['title']}' associated with Author: '{$targetData['name']}' (Record reference space ID: {$book_id})";
        
        $stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'DELETE', 'Book', ?)");
        $stmtLog->execute([$user_id, $username, $detailsText]);
    }
}
header("Location: index.php");
exit();
?>
