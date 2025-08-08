<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/helpers.php';
$settings = db()->query('SELECT * FROM settings LIMIT 1')->fetch_assoc() ?: ['site_name' => 'My Store'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($settings['site_name']); ?></title>
  <link rel="stylesheet" href="assets/win7.css" />
</head>
<body>
  <div class="window">
    <div class="titlebar">
      <span><?= e($settings['site_name']); ?></span>
      <span class="right">
        <?php if (isAuthenticated()): $u = currentUser(); ?>
          Logged in as <?= e($u['username']); ?>
        <?php endif; ?>
      </span>
    </div>
    <div class="content">
      <div class="nav">
        <a href="index.php">Dashboard</a>
        <a href="config.php">Config</a>
        <?php if (!isAuthenticated()): ?>
          <a href="login.php">Login</a>
          <a href="register.php">Registration</a>
        <?php else: ?>
          <a href="logout.php">Logout</a>
        <?php endif; ?>
      </div>

