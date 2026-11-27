<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../includes/auth.php';
require_role(['student']);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
require_once __DIR__.'/../includes/header.php';
?>
<main class="container"><section class="panel"><span class="badge success">Safe simulated link</span><h1>Stop. Verify. Report.</h1><p>This link stayed inside CyberShield. It did not open a real website or collect any information.</p><ol><li>Do not interact with links in unexpected email messages.</li><li>Verify through an official address you know.</li><li>Never enter passwords or codes after following a link.</li><li>Report the suspicious message.</li></ol><a class="btn btn-primary" href="scenarios.php">Return to scenarios</a></section></main>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
