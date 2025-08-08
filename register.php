<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/helpers.php';

if (isAuthenticated()) {
    redirect('index.php');
}

$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = 'user';
    if ($username === '' || $password === '') {
        $error = 'All fields are required.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE username = ?');
        $check->bind_param('s', $username);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $now = date('Y-m-d H:i:s');
            $stmt = db()->prepare('INSERT INTO users (username, password_hash, role, created_at) VALUES (?,?,?,?)');
            $stmt->bind_param('ssss', $username, $hash, $role, $now);
            if ($stmt->execute()) {
                $message = 'Registration successful. You can now login.';
            } else {
                $error = 'Registration failed.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - My Store</title>
    <link rel="stylesheet" href="assets/win7.css">
</head>
<body class="<?= e((db()->query('SELECT theme FROM settings LIMIT 1')->fetch_assoc()['theme'] ?? 'light') === 'dark' ? 'dark' : '') ?>">
    <div class="window">
        <div class="titlebar">
            <span>Registration</span>
        </div>
        <div class="content">
            <div class="nav">
                <a href="login.php">Login</a>
                <a href="register.php">Registration</a>
            </div>

            <div class="panel">
                <h3>Registration</h3>
                <?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
                <form method="post">
                    <label>Username</label>
                    <input name="username" required />
                    <label>Password</label>
                    <input type="password" name="password" required />
                    <br/>
                    <button type="submit">Create account</button>
                </form>
            </div>

            <div class="footer muted">Windows 7 style UI • Demo</div>
        </div>
    </div>
</body>
</html>

