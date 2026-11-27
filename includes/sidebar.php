<?php
$role = $user['role'] ?? '';
$base = '/cybershield';
?>
<aside class="sidebar">
    <?php if ($role === 'student'): ?>
        <a href="<?= $base ?>/student/dashboard.php">Dashboard</a>
        <a href="<?= $base ?>/student/scenarios.php">Scenarios</a>
        <a href="<?= $base ?>/student/results.php">My Results</a>
        <a href="<?= $base ?>/student/learning.php">Learning Center</a>
        <a href="<?= $base ?>/student/leaderboard.php">Leaderboard</a>
        <a href="<?= $base ?>/student/profile.php">Profile</a>
    <?php elseif ($role === 'instructor'): ?>
        <a href="<?= $base ?>/instructor/dashboard.php">Dashboard</a>
        <a href="<?= $base ?>/instructor/scenarios.php">Scenarios</a>
        <a href="<?= $base ?>/instructor/students.php">Students</a>
        <a href="<?= $base ?>/instructor/analytics.php">Analytics</a>
    <?php elseif ($role === 'admin'): ?>
        <a href="<?= $base ?>/admin/dashboard.php">Dashboard</a>
        <a href="<?= $base ?>/admin/users.php">Users</a>
        <a href="<?= $base ?>/admin/scenarios.php">Scenarios</a>
        <a href="<?= $base ?>/admin/reports.php">Reports</a>
        <a href="<?= $base ?>/admin/analytics.php">Analytics</a>
    <?php endif; ?>
</aside>
