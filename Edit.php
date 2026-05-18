<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'config/config_db.php';

$id = $_GET['id']; // This is the book_id passed from index.php

// 1. Fetch both the Book details AND the connected Author details
$stmt = $pdo->prepare("SELECT b.*, a.name AS author_name, a.author_id 
                       FROM books b 
                       JOIN authors a ON b.author_id = a.author_id 
                       WHERE b.book_id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch();

// Redirect if the record doesn't exist
if (!$record) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['update'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    
    // Sanitize user inputs safely against XSS
    $new_author_name = htmlspecialchars(trim($_POST['author_name']), ENT_QUOTES, 'UTF-8');
    $new_title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');
    $new_price = floatval($_POST['price']);

    // Track what exactly is changing for the activity logs
    $changes = [];

    // 2. Check and Update the PARENT Entity (Author) if it changed
    if ($new_author_name !== $record['author_name']) {
        $stmtAuthor = $pdo->prepare("UPDATE authors SET name = ?, last_updated_by = ? WHERE author_id = ?");
        $stmtAuthor->execute([$new_author_name, $user_id, $record['author_id']]);
        
        $changes[] = "Author Name ('{$record['author_name']}' -> '{$new_author_name}')";
        
        // Log the Parent Update
        $logParent = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'UPDATE', 'Author', ?)");
        $logParent->execute([$user_id, $username, "Updated Parent Author ID {$record['author_id']}: Name changed to '$new_author_name'"]);
    }

    // 3. Check and Update the CHILD Entity (Book) if it changed
    if ($new_title !== $record['title'] || $new_price !== floatval($record['price'])) {
        $stmtBook = $pdo->prepare("UPDATE books SET title = ?, price = ?, last_updated_by = ? WHERE book_id = ?");
        $stmtBook->execute([$new_title, $new_price, $user_id, $id]);
        
        if ($new_title !== $record['title']) $changes[] = "Book Title ('{$record['title']}' -> '{$new_title}')";
        if ($new_price !== floatval($record['price'])) $changes[] = "Price (\${$record['price']} -> \${$new_price})";

        // Log the Child Update
        $logChild = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'UPDATE', 'Book', ?)");
        $logChild->execute([$user_id, $username, "Updated Child Book ID {$id}: Title/Price modified."]);
    }

    // 4. Create a combined log entry if anything changed at all
    if (!empty($changes)) {
        $summary = "Modified record entry. Changes: " . implode(', ', $changes);
        $logGlobal = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'UPDATE', 'System', ?)");
        $logGlobal->execute([$user_id, $username, $summary]);
    }

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Entry</title>
    <style>
        :root {
            --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e;
            --accent: #9f927b; --text: #e5e8ec;
        }
        body {
            background-color: var(--bg); color: var(--text);
            font-family: sans-serif; display: flex;
            justify-content: center; align-items: center;
            min-height: 100vh; margin: 0;
        }
        .container {
            display: flex; flex-direction: column;
            background: #1a1d23; padding: 30px;
            border-radius: 8px; border: 1px solid var(--accent);
            width: 100%; max-width: 400px;
            margin: 20px;
        }
        form { display: flex; flex-direction: column; gap: 15px; }
        input {
            padding: 12px; background: #252a31; color: var(--text);
            border: 1px solid var(--primary); border-radius: 4px;
        }
        label { font-weight: bold; color: var(--primary); font-size: 0.9em; }
        button {
            background-color: var(--secondary); color: white;
            padding: 12px; border: none; border-radius: 4px;
            cursor: pointer; font-weight: bold; margin-top: 10px;
        }
        button:hover { background-color: var(--accent); }
        a { color: var(--primary); text-align: center; margin-top: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: var(--primary); text-align: center; margin-top: 0;">Update Entry Details</h2>
        <form method="POST">
            <label>Author Name (Parent Entity):</label>
            <input type="text" name="author_name" value="<?= htmlspecialchars($record['author_name']) ?>" required>

            <label>Book Title (Child Entity):</label>
            <input type="text" name="title" value="<?= htmlspecialchars($record['title']) ?>" required>
            
            <label>Price ($):</label>
            <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($record['price']) ?>" required>
            
            <button type="submit" name="update">Update Changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </div>
</body>
</html>