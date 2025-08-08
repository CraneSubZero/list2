<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/helpers.php';
requireAuth();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = trim($_POST['site_name'] ?? 'My Store');
    $theme = trim($_POST['theme'] ?? 'light');
    $exists = db()->query('SELECT id FROM settings LIMIT 1')->fetch_assoc();
    if ($exists) {
        $stmt = db()->prepare('UPDATE settings SET site_name = ?, theme = ? WHERE id = ?');
        $id = (int)$exists['id'];
        $stmt->bind_param('ssi', $siteName, $theme, $id);
        $stmt->execute();
    } else {
        $stmt = db()->prepare('INSERT INTO settings (site_name, theme) VALUES (?,?)');
        $stmt->bind_param('ss', $siteName, $theme);
        $stmt->execute();
    }
    $message = 'Settings saved.';
}

$settings = db()->query('SELECT * FROM settings LIMIT 1')->fetch_assoc() ?: ['site_name' => 'My Store', 'theme' => 'light'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit - My Store</title>
    <link rel="stylesheet" href="assets/win7.css">
</head>
<body class="<?= e((db()->query('SELECT theme FROM settings LIMIT 1')->fetch_assoc()['theme'] ?? 'light') === 'dark' ? 'dark' : '') ?>">
    <div class="window">
        <div class="titlebar">
            <span>Edit</span>
            <span class="right">Welcome, <?= e(currentUser()['username']) ?></span>
        </div>
        <div class="content">
            <div class="nav">
                <a href="index.php">Dashboard</a>
                <a href="config.php">Edit</a>
                <a href="logout.php">Logout</a>
            </div>

            <div class="panel">
                <h3>Edit</h3>
                <?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
                <form method="post">
                    <label>Site name</label>
                    <input name="site_name" value="<?= e($settings['site_name']) ?>" />

                    <label>Theme</label>
                    <select name="theme">
                        <option value="light" <?= $settings['theme']==='light'?'selected':'' ?>>Light</option>
                        <option value="dark" <?= $settings['theme']==='dark'?'selected':'' ?>>Dark</option>
                    </select>
                    <br/>
                    <button type="submit">Save</button>
                </form>
            </div>

            <div class="footer muted">Windows 7 style UI • Demo</div>
        </div>
    </div>
</body>
</html>

