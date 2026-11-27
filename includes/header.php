<?php
$base = '/cybershield';
$user = function_exists('current_user') ? current_user() : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CyberShield</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= $base ?>/index.php"><span class="brand-mark">CS</span><span>CyberShield</span></a>
    <?php if ($user): ?>
        <div class="topbar-actions">
            <span class="muted"><?= e($user['full_name']) ?></span>
            <a class="btn btn-ghost btn-sm" href="<?= $base ?>/auth/logout.php">Logout</a>
        </div>
    <?php else: ?>
        <div class="topbar-actions"><a class="btn btn-primary btn-sm" href="<?= $base ?>/auth/login.php">Login</a></div>
    <?php endif; ?>
</header>
