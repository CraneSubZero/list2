<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/helpers.php';

if (isAuthenticated()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $stmt = db()->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            redirect('index.php');
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - My Store</title>
    <link rel="stylesheet" href="assets/win7.css">
</head>
<body class="<?= e((db()->query('SELECT theme FROM settings LIMIT 1')->fetch_assoc()['theme'] ?? 'light') === 'dark' ? 'dark' : '') ?>">
    <div class="window">
        <div class="titlebar">
            <span>Login</span>
        </div>
        <div class="content">
            <div class="nav">
                <a href="login.php">Login</a>
                <a href="register.php">Registration</a>
            </div>

            <div class="panel">
                <h3>Login</h3>
                <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
                <form method="post">
                    <label>Username</label>
                    <input name="username" required />
                    <label>Password</label>
                    <input type="password" name="password" required />
                    <br/>
                    <button type="submit">Login</button>
                </form>
            </div>

            <div class="footer muted">Windows 7 style UI • Demo</div>
        </div>
    </div>
</body>
</html>

