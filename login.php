<?php
session_start();
include_once 'config/config_db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <style>
        :root { --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e; --accent: #9f927b; --text: #e5e8ec; }
        body { background-color: var(--bg); color: var(--text); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: #1a1d23; padding: 30px; border-radius: 8px; border: 1px solid var(--accent); width: 100%; max-width: 350px; }
        form { display: flex; flex-direction: column; gap: 15px; }
        input { padding: 12px; background: #252a31; color: var(--text); border: 1px solid var(--primary); border-radius: 4px; }
        button { background-color: var(--secondary); color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: var(--accent); }
        a { color: var(--primary); text-align: center; text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: var(--primary);">Login System</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Sign In</button>
            <a href="register.php">Need an account? Register here</a>
        </form>
    </div>
</body>
</html>
