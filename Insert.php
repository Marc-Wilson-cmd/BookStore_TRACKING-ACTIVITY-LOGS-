<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'config/config_db.php';

if(isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    // 1. Sanitize input variables safely
    $safe_author_name = htmlspecialchars(trim($_POST['author_name']), ENT_QUOTES, 'UTF-8');
    $safe_title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');
    $price = floatval($_POST['price']);

    // 2. Insert Author (Parent)
    $stmt1 = $pdo->prepare("INSERT INTO authors (name, added_by, last_updated_by) VALUES (?, ?, ?)");
    $stmt1->execute([$safe_author_name, $user_id, $user_id]);
    $author_id = $pdo->lastInsertId();

    // Log Parent Creation
    $log1 = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'CREATE', 'Author', ?)");
    $log1->execute([$user_id, $username, "Added new author record: '$safe_author_name'"]);

    // 3. Insert Book (Child)
    $stmt2 = $pdo->prepare("INSERT INTO books (title, price, author_id, added_by, last_updated_by) VALUES (?, ?, ?, ?, ?)");
    $stmt2->execute([$safe_title, $price, $author_id, $user_id, $user_id]);

    // Log Child Creation
    $log2 = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'CREATE', 'Book', ?)");
    $log2->execute([$user_id, $username, "Added new book title: '$safe_title' under author '$safe_author_name' at price $$price"]);

    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Author & Book</title>
    <style>
        :root { --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e; --accent: #9f927b; --text: #e5e8ec; }
        body { background-color: var(--bg); color: var(--text); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { display: flex; flex-direction: column; background: #1a1d23; padding: 30px; border-radius: 8px; border: 1px solid var(--accent); width: 100%; max-width: 400px; }
        form { display: flex; flex-direction: column; gap: 15px; }
        input { padding: 12px; background: #252a31; color: var(--text); border: 1px solid var(--primary); border-radius: 4px; }
        button { background-color: var(--secondary); color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: var(--accent); }
        a { color: var(--primary); text-align: center; margin-top: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: var(--primary); text-align: center;">Register Entry</h2>
        <form method="POST" action="Insert.php">
            <input type="text" name="author_name" placeholder="Author Name" required>
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="number" name="price" step="0.01" placeholder="Price (e.g. 19.99)" required>
            <button type="submit" name="submit">Save Record</button>
            <a href="index.php">View All Records</a>
        </form>
    </div>
</body>
</html>
