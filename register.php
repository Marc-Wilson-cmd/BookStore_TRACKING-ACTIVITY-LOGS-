<?php
include_once 'config/config_db.php';

if (isset($_POST['register'])) {
    $password = $_POST['password'];
    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';

    if (!preg_match($pattern, $password)) {
        echo "<script>alert('Password must be 8+ characters with uppercase, lowercase, and numbers.');</script>";
    } else {
        // Collect all variables INSIDE the else block
        $username = $_POST['username'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $address = $_POST['address'];
        $age = $_POST['age'];

        // Prepare and Execute must be INSIDE the else block
        $stmt = $pdo->prepare("INSERT INTO users (username, password, first_name, last_name, address, age) VALUES (?, ?, ?, ?, ?, ?)");
        
        // Pass the $hashed_password variable here, NOT $password
        if ($stmt->execute([$username, $hashed_password, $first_name, $last_name, $address, $age])) {
            echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Registration</title>
    <style>
        :root { --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e; --accent: #9f927b; --text: #e5e8ec; }
        body { background-color: var(--bg); color: var(--text); font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: #1a1d23; padding: 30px; border-radius: 8px; border: 1px solid var(--accent); width: 100%; max-width: 400px; }
        form { display: flex; flex-direction: column; gap: 12px; }
        input { padding: 10px; background: #252a31; color: var(--text); border: 1px solid var(--primary); border-radius: 4px; }
        button { background-color: var(--secondary); color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background-color: var(--accent); }
        a { color: var(--primary); text-align: center; text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="text-align: center; color: var(--primary);">User Registration</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="number" name="age" placeholder="Age" required>
            <button type="submit" name="register">Register Account</button>
            <a href="login.php">Already have an account? Login here</a>
        </form>
    </div>
</body>
</html>
