<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($identifier === '' || $password === '') {
        $error = 'Enter both your email or username and password.';
    } else {
        $key = 'login_attempts_' . preg_replace('/[^a-z0-Z]/', '', $_SERVER['REMOTE_ADDR'] ?? 'local');
        $_SESSION[$key] = ($_SESSION[$key] ?? 0);
        if ($_SESSION[$key] >= 5) {
            $error = 'Too many failed attempts. Please wait and try again.';
        } else {
            $stmt = db()->prepare('SELECT * FROM users WHERE (email = ? OR username = ?) AND account_status = "active" LIMIT 1');
            $stmt->execute([$identifier,$identifier]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                unset($_SESSION[$key]);
                $_SESSION['user'] = [
                    'id'=>$user['id'],'full_name'=>$user['full_name'],'username'=>$user['username'],
                    'email'=>$user['email'],'role'=>$user['role'],'last_activity'=>time()
                ];
                db()->prepare('UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?')->execute([$user['id']]);
                audit_log(db(), (int)$user['id'], 'User logged in', 'auth');
                redirect('/cybershield/' . $user['role'] . '/dashboard.php');
            }
            $_SESSION[$key] = (int)$_SESSION[$key] + 1;
            $error = 'Invalid credentials or inactive account.';
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<main class="auth-wrap">
    <form class="auth-card" method="post">
        <h1>Welcome back</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if (isset($_GET['timeout'])): ?><div class="alert alert-warning">Your session timed out.</div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email or username<input name="identifier" autocomplete="username" required></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="btn btn-primary" type="submit">Sign in</button>
        <p class="auth-link">New to CyberShield? <a href="register.php">Create account</a></p>
    </form>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
