<?php
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $valid = isset($_POST['csrf_token']) &&
            hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token']);
        if (!$valid) {
            http_response_code(403);
            exit('Invalid or missing CSRF token.');
        }
    }
}
