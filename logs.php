<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once 'config/config_db.php';

// Pull up system transaction history sequence entries chronologically back-to-front
$stmt = $pdo->query("SELECT * FROM activity_logs ORDER BY timestamp DESC");
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>System Security Activity Logs</title>
    <style>
        :root { --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e; --accent: #9f927b; --text: #e5e8ec; }
        body { background-color: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        h2 { color: var(--primary); border-bottom: 2px solid var(--secondary); }
        .container { width: 95%; max-width: 1100px; background: #1a1d23; padding: 20px; border-radius: 8px; border: 1px solid var(--accent); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid var(--accent); padding: 12px; text-align: left; }
        th { background-color: #252a31; color: var(--primary); text-align: center; }
        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.85em; text-align: center; display: inline-block; }
        .bg-create { background-color: #2e7d32; color: #fff; }
        .bg-read { background-color: #1565c0; color: #fff; }
        .bg-update { background-color: #ef6c00; color: #fff; }
        .bg-delete { background-color: #c62828; color: #fff; }
        a { color: var(--primary); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <h2>📋 System Activity Logs Audit Trail</h2>
    <div class="container">
        <p><a href="index.php">← Back to Dashboard Inventory</a></p>
        <blockquote style="border-left: 4px solid var(--secondary); padding-left: 15px; margin: 15px 0; color: #b1bac7; font-style: italic;">
            Security Notice: Entries in this journal register are immutable. Row modification operations or target deletion capabilities are restricted.
        </blockquote>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">Log ID</th>
                    <th style="width: 15%;">Timestamp</th>
                    <th style="width: 15%;">Operator Account</th>
                    <th style="width: 10%;">Action</th>
                    <th style="width: 12%;">Target Scope</th>
                    <th>Detailed Transaction Footprint</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($logs) > 0): ?>
                    <?php foreach($logs as $log): ?>
                        <?php
                            $badgeClass = 'bg-read';
                            if($log['action_type'] === 'CREATE') $badgeClass = 'bg-create';
                            if($log['action_type'] === 'UPDATE') $badgeClass = 'bg-update';
                            if($log['action_type'] === 'DELETE') $badgeClass = 'bg-delete';
                        ?>
                        <tr>
                            <td style="text-align: center;"><?= $log['log_id'] ?></td>
                            <td><?= $log['timestamp'] ?></td>
                            <td><strong><?= htmlspecialchars($log['username']) ?></strong> (ID: <?= $log['user_id'] ?? 'NULL' ?>)</td>
                            <td style="text-align: center;"><span class="badge <?= $badgeClass ?>"><?= $log['action_type'] ?></span></td>
                            <td style="text-align: center; font-weight: 500;"><?= htmlspecialchars($log['entity_affected']) ?></td>
                            <td><?= htmlspecialchars($log['details']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No operations recorded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
