<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'config/config_db.php';

// Log the READ action when the user views the main database table
$stmtLog = $pdo->prepare("INSERT INTO activity_logs (user_id, username, action_type, entity_affected, details) VALUES (?, ?, 'READ', 'System', 'User viewed the dashboard and inventory records')");
$stmtLog->execute([$_SESSION['user_id'], $_SESSION['username']]);

// Handle searching across both parent and child values
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $queryStr = "SELECT a.name, b.title, b.price, b.book_id, b.last_updated,
                        u1.username AS creator, u2.username AS updater
                 FROM books b
                 JOIN authors a ON a.author_id = b.author_id
                 LEFT JOIN users u1 ON b.added_by = u1.user_id
                 LEFT JOIN users u2 ON b.last_updated_by = u2.user_id
                 WHERE a.name LIKE ? OR b.title LIKE ?";
    $stmt = $pdo->prepare($queryStr);
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT a.name, b.title, b.price, b.book_id, b.last_updated,
                                u1.username AS creator, u2.username AS updater
                         FROM books b
                         JOIN authors a ON a.author_id = b.author_id
                         LEFT JOIN users u1 ON b.added_by = u1.user_id
                         LEFT JOIN users u2 ON b.last_updated_by = u2.user_id");
}
$records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Store Inventory</title>
    <style>
        :root { --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e; --accent: #9f927b; --text: #e5e8ec; }
        body { background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; flex-direction: column; align-items: center; min-height: 100vh; padding: 20px; }
        h2 { color: var(--primary); border-bottom: 2px solid var(--secondary); }
        .container { display: flex; flex-direction: column; gap: 15px; width: 95%; max-width: 1100px; background: #1a1d23; padding: 20px; border-radius: 8px; border: 1px solid var(--accent); }
        input, button { padding: 10px; border-radius: 4px; border: 1px solid var(--primary); background: #252a31; color: var(--text); }
        button { background-color: var(--secondary); color: white; border: none; cursor: pointer; transition: 0.3s; font-weight: bold; }
        button:hover { background-color: var(--accent); }
        .search-box { display: flex; gap: 10px; margin-bottom: 15px; }
        .search-box input { flex-grow: 1; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; background: #1a1d23; }
        td, th { border: 1px solid var(--accent); padding: 12px; text-align: center; }
        th { background-color: #252a31; color: var(--primary); }
        a { color: var(--primary); text-decoration: none; font-weight: bold; }
        a:hover { color: var(--accent); }
        .nav-links { display: flex; gap: 20px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>📚 Book Store Management</h2>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--secondary); padding-bottom: 10px;">
            <span>Logged in as: <strong style="color: var(--accent);"><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="logout.php" style="background: var(--secondary); color: white; padding: 5px 15px; border-radius: 4px; font-size: 0.8em;">Logout</a>
        </div>

        <div class="nav-links">
            <a href="Insert.php">➕ Add New Entry</a>
            <a href="logs.php" style="color: var(--accent);">📋 View Activity Logs</a>
        </div>

        <form method="GET" action="index.php" class="search-box">
            <input type="text" name="search" placeholder="Search by Author Name or Book Title..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
                <button type="button" onclick="window.location='index.php'" style="background:#4a4a4a;">Clear</button>
            <?php endif; ?>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>Author</th>
                    <th>Book Title</th>
                    <th>Price</th>
                    <th>Added By</th>
                    <th>Last Updated By</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($records) > 0): ?>
                    <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td>$<?= htmlspecialchars(number_format($row['price'], 2)) ?></td>
                            <td><?= htmlspecialchars($row['creator'] ?? 'System') ?></td>
                            <td><?= htmlspecialchars($row['updater'] ?? 'None') ?></td>
                            <td><?= htmlspecialchars($row['last_updated']) ?></td>
                            <td>
                                <a href="Edit.php?id=<?= $row['book_id'] ?>">Edit</a> |
                                <a href="Delete.php?id=<?= $row['book_id'] ?>" style="color:var(--secondary)" onclick="return confirm('Are you sure you want to delete this record? This action cannot be undone.');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No records matched your search query.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
