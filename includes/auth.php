<?php
require_once __DIR__ . '/../config/app.php';

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): array {
    $user = current_user();
    if (!$user) {
        header('Location: /cybershield/auth/login.php');
        exit;
    }
    if (isset($user['last_activity']) && time() - (int)$user['last_activity'] > 1800) {
        session_unset();
        session_destroy();
        header('Location: /cybershield/auth/login.php?timeout=1');
        exit;
    }
    $_SESSION['user']['last_activity'] = time();
    return $user;
}

function require_role(array $roles): array {
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        require __DIR__ . '/header.php';
        echo '<main class="container py-5"><div class="alert alert-danger">Access denied.</div></main>';
        require __DIR__ . '/footer.php';
        exit;
    }
    return $user;
}
