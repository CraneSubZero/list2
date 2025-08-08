<?php
declare(strict_types=1);

session_start();

function isAuthenticated(): bool {
    return isset($_SESSION['user_id']);
}

function requireAuth(): void {
    if (!isAuthenticated()) {
        header('Location: login.php');
        exit;
    }
}

function currentUser(): ?array {
    if (!isAuthenticated()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? 'user',
        'role' => $_SESSION['role'] ?? 'user',
    ];
}

