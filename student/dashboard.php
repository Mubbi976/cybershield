<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
$user=require_role(['student']);
$pdo=db(); $uid=(int)$user['id'];
$stats=$pdo->prepare('SELECT COUNT(*) completed,COALESCE(AVG(percentage),0) average,COALESCE(MAX(percentage),0) highest FROM attempts WHERE user_id=? AND status="completed"');
$stats->execute([$uid]); $data=$stats->fetch();
$level=(int)floor((float)$data['average']/20)+1;
$recent=$pdo->prepare('SELECT a.*,s.title FROM attempts a JOIN scenarios s ON s.id=a.scenario_id WHERE a.user_id=? ORDER BY a.completed_at DESC LIMIT 5');
$recent->execute([$uid]); $recentRows=$recent->fetchAll();
require_once __DIR__.'/../includes/header.php';
?>
<div class="app-shell"><?php require __DIR__.'/../includes/sidebar.php'; ?><main class="main">
<div class="page-head"><div><span class="eyebrow">Student overview</span><h1>Learning dashboard</h1></div></div>
<section class="grid">
<div class="stat"><span class="muted">Completed</span><strong><?= (int)$data['completed'] ?></strong></div>
<div class="stat"><span class="muted">Average score</span><strong><?= number_format((float)$data['average'],1) ?>%</strong></div>
<div class="stat"><span class="muted">Highest score</span><strong><?= number_format((float)$data['highest'],1) ?>%</strong></div>
<div class="stat"><span class="muted">Learning level</span><strong><?= $level ?></strong></div>
</section>
<section class="panel" style="margin-top:18px"><h2>Recent activity</h2>
<?php if(!$recentRows):?><div class="empty">No simulations completed yet. Choose a scenario to begin.</div><?php else:?>
<div class="table-wrap"><table class="table"><thead><tr><th>Scenario</th><th>Score</th><th>Status</th><th>Completed</th></tr></thead><tbody>
<?php foreach($recentRows as $r):?><tr><td><?=e($r['title'])?></td><td><?=number_format((float)$r['percentage'],1)?>%</td><td><span class="badge success"><?=e($r['status'])?></span></td><td><?=e($r['completed_at'])?></td></tr><?php endforeach;?>
</tbody></table></div><?php endif;?></section>
</main></div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
