<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim((string)$_POST['full_name']);
    $username = trim((string)$_POST['username']);
    $email = trim((string)$_POST['email']);
    $password = (string)$_POST['password'];
    $confirm = (string)$_POST['password_confirm'];
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_.-]{2,59}$/',$username)) $error = 'Use a 3–60 character username beginning with a letter.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 8) $error = 'Password must contain at least 8 characters.';
    elseif (!hash_equals($password,$confirm)) $error = 'Passwords do not match.';
    else {
        try {
            $stmt=db()->prepare('INSERT INTO users (full_name,username,email,password_hash,role) VALUES (?,?,?,?,\"student\")');
            $stmt->execute([$name,$username,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $success='Registration successful. You can now sign in.';
        } catch (PDOException $e) {
            $error='That username or email is already registered.';
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<main class="auth-wrap">
<form class="auth-card" method="post">
<h1>Create student account</h1>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<?php if($success):?><div class="alert alert-success"><?=e($success)?></div><?php endif;?>
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<label>Full name<input name="full_name" minlength="2" required></label>
<label>Username<input name="username" required></label>
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<label>Confirm password<input type="password" name="password_confirm" minlength="8" required></label>
<button class="btn btn-primary" type="submit">Register</button>
</form></main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
