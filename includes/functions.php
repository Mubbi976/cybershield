<?php
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function audit_log(PDO $pdo, ?int $userId, string $action, string $entityType, ?int $entityId = null): void {
    $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $action, $entityType, $entityId, $_SERVER['REMOTE_ADDR'] ?? null]);
}

function neutralize_csv_formula(string $value): string {
    $value = (string)$value;
    if ($value !== '' && str_contains('=+-@', $value[0])) $value = "'" . $value;
    return str_replace(["\r", "\n"], ' ', $value);
}
