<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';
?>
<main class="landing">
    <section class="hero">
        <span class="eyebrow">Educational cybersecurity platform</span>
        <h1>Learn to recognize <span>phishing</span> before it is too late.</h1>
        <p>Inspect fictional emails, identify warning signs, make safe decisions, and track your security awareness.</p>
        <div class="hero-actions">
            <?php if (current_user()): ?>
                <a class="btn btn-primary" href="/cybershield/<?= e(current_user()['role']) ?>/dashboard.php">Open dashboard</a>
            <?php else: ?>
                <a class="btn btn-primary" href="/cybershield/auth/register.php">Create account</a>
                <a class="btn btn-ghost" href="/cybershield/auth/login.php">Sign in</a>
            <?php endif; ?>
        </div>
    </section>
    <section class="feature-grid">
        <article class="card"><h3>Interactive simulations</h3><p>Practice with controlled, clearly fictional email scenarios.</p></article>
        <article class="card"><h3>Rule-based analysis</h3><p>See how predefined indicators contribute to a risk score.</p></article>
        <article class="card"><h3>Progress tracking</h3><p>Measure accuracy, category strengths, and improvement.</p></article>
    </section>
    <p class="notice">CyberShield uses educational rules and predefined indicators. It is not a production email security gateway.</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
