<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/csrf.php';
$user=require_role(['student']);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id){http_response_code(404);exit('Scenario not found.');}
$pdo=db();
$stmt=$pdo->prepare('SELECT * FROM scenarios WHERE id=? AND status="published"');$stmt->execute([$id]);$scenario=$stmt->fetch();
if(!$scenario){http_response_code(404);exit('Scenario not found.');}
$ind=$pdo->prepare('SELECT * FROM phishing_indicators WHERE scenario_id=?');$ind->execute([$id]);$indicators=$ind->fetchAll();
$qs=$pdo->prepare('SELECT * FROM questions WHERE scenario_id=? ORDER BY sort_order,id');$qs->execute([$id]);$questions=$qs->fetchAll();
foreach($questions as &$q){$o=$pdo->prepare('SELECT * FROM answer_options WHERE question_id=? ORDER BY id');$o->execute([(int)$q['id']]);$q['options']=$o->fetchAll();}unset($q);
$scores=['low'=>5,'medium'=>10,'high'=>20,'critical'=>30];
$risk=min(100,array_sum(array_map(fn($i)=>$scores[$i['severity']]??0,$indicators)));
$riskLevel=$risk<20?'Low Risk':($risk<40?'Moderate Risk':($risk<70?'High Risk':'Critical Risk'));
require_once __DIR__.'/../includes/header.php';
?>
<div class="app-shell"><?php require __DIR__.'/../includes/sidebar.php';?><main class="main">
<div class="page-head"><div><span class="eyebrow">Controlled email simulation</span><h1><?=e($scenario['title'])?></h1></div><span class="badge"><?=e($scenario['difficulty'])?></span></div>
<div class="email-layout" body="0">
<article class="email-card" id="emailCard" data-scenario="<?= (int)$scenario['id'] ?>">
<div class="email-head"><strong><?=e($scenario['sender_name'])?></strong> &lt;<?=e($scenario['sender_email']) ?>&gt;<div class="email-meta"><?=e($scenario['subject'])?> · Received 27 Nov 2026 15:30 · Fictional simulation</div></div>
<div class="email-body"><?=nl2br(e($scenario['email_body']))?><br><br>
<button type="button" class="email-link" id="simulatedLink">Open simulated link</button></div>
</article>
<aside class="panel decision-panel"><h3>What would you do?</h3><p>Choose a safe action based on the email.</p>
<form id="attemptForm" action="/cybershield/api/submit_attempt.php" method="post">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<input type="hidden" name="scenario_id" value="<?= (int)$scenario['id']?>">
<input type="hidden" name="started_at" value="<?=time()?>"><input type="hidden" name="safe_click" id="safeClick" value="0">
<div class="decision-grid">
<?php foreach(['report'=>'Report phishing','suspicious'=>'Mark as suspicious','trust'=>'Trust the email','ignore'=>'Ignore the email'] as$v=>$label):?><label><input type="radio" name="decision" value="<?=e($v)?>" required> <?=e($label)?></label><?php endforeach;?>
</div>
<h4>Knowledge check</h4>
<?php foreach($questions as$i=>$q):?><fieldset style="border:0;padding:0"><legend><?=e($q['question_text'])?></legend>
<?php foreach($q['options'] as$o):?><label style="display:block;margin:7px 0"><input type="radio" name="answer[<?= (int)$q['id']?>]" value="<?=e($o['option_value'])?>" required> <?=e($o['option_text'])?></label><?php endforeach;?></fieldset><?php endforeach;?>
<button class="btn btn-primary" style="width:100%;margin-top:14px" type="submit">Submit attempt</button>
</form>
<form action="/cybershield/api/report_scenario.php" method="post" style="margin-top:12px">
<input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<input type="hidden" name="scenario_id" value="<?= (int)$scenario['id']?>">
<input name="report_reason" value="Suspicious scenario" aria-label="Report reason" style="width:100%;padding:8px;margin-bottom:6px">
<textarea name="report_details" placeholder="Optional details" style="width:100%;padding:8px"></textarea>
<button class="btn btn-ghost" type="submit" style="width:100%">Report this scenario</button>
</form>
</aside></div>
<section class="panel" style="margin-top:18px"><h3>Educational rule analysis</h3><p>Risk score: <strong><?= $risk ?>/100</strong> — <strong><?=e($riskLevel)?></strong></p><p><?=e($scenario['explanation'])?></p><p>CyberShield uses educational rules and predefined indicators. It is not a production email security gateway.</p></section>
</main></div>
<script src="/cybershield/assets/js/simulation.js"></script>
<script>
document.getElementById('simulatedLink').addEventListener('click',function(e){window.safeLinkClick(e);});
document.getElementById('attemptForm').addEventListener('change',function(){document.getElementById('safeClick').value=document.body.dataset.safeLinkClicked||'0';});
</script>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
