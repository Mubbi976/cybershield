<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
$user=require_role(['student']);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$pdo=db();
if($id){
$stmt=$pdo->prepare('SELECT a.*,s.title,s.explanation,s.correct_decision FROM attempts a JOIN scenarios s ON s.id=a.scenario_id WHERE a.id=? AND a.user_id=?');
$stmt->execute([$id,(int)$user['id']]);$attempt=$stmt->fetch();
$attempts=[];
}else{
$stmt=$pdo->prepare('SELECT a.*,s.title,s.explanation,s.correct_decision FROM attempts a JOIN scenarios s ON s.id=a.scenario_id WHERE a.user_id=? ORDER BY a.completed_at DESC');
$stmt->execute([(int)$user['id']]);$attempts=$stmt->fetchAll();$attempt=null;
}
require_once __DIR__.'/../includes/header.php';
?>
<div class="app-shell"><?php require __DIR__.'/../includes/sidebar.php';?><main class="main"><div class="page-head"><h1>Simulation results</h1></div>
<?php if(!$attempt&&!isset($attempts)):?><div class="panel empty">Complete a simulation to view results.</div>
<?php elseif($attempt):?><section class="panel"><span class="badge"><?=e($attempt['status'])?></span><h2><?=e($attempt['title'])?></h2><div class="grid"><div class="stat"><span>Score</span><strong><?= (int)$attempt['score']?> / <?= (int)$attempt['maximum_score']?></strong></div><div class="stat"><span>Percentage</span><strong><?=number_format((float)$attempt['percentage'],1)?>%</strong></div><div class="stat"><span>Your decision</span><strong><?=e($attempt['decision'])?></strong></div><div class="stat"><span>Correct decision</span><strong><?=e($attempt['correct_decision'])?></strong></div></div><h3>Explanation</h3><p><?=e($attempt['explanation'])?></p><h3>Improvement suggestion</h3><p>Review the sender, domain, urgency, attachment, and request for sensitive information before deciding.</p></section>
<?php else:?><section class="panel"><div class="table-wrap"><table class="table"><thead><tr><th>Scenario</th><th>Score</th><th>Date</th><th></th></tr></thead><tbody><?php foreach($attempts as$a):?><tr><td><?=e($a['title'])?></td><td><?=number_format((float)$a['percentage'],1)?>%</td><td><?=e($a['completed_at'])?></td><td><a href="results.php?id=<?=(int)$a['id']?>">Review</a></td></tr><?php endforeach;?></tbody></table></div></section><?php endif;?>
</main></div><?php require_once __DIR__.'/../includes/footer.php'; ?>
