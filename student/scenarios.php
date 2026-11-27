<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
$user=require_role(['student']);
$search=trim((string)($_GET['search']??''));
$difficulty=trim((string)($_GET['difficulty']??''));
$allowed=['easy','medium','hard'];
$sql='SELECT * FROM scenarios WHERE status="published"';
$params=[];
if($search!==''){$sql.=' AND (title LIKE ? OR category LIKE ?)';$like='%'.$search.'%';$params=[$like,$like];}
if(in_array($difficulty,$allowed,true)){ $sql.=' AND difficulty=?';$params[]=$difficulty;}
$sql.=' ORDER BY created_at DESC';
$stmt=db()->prepare($sql);$stmt->execute($params);$scenarios=$stmt->fetchAll();
require_once __DIR__.'/../includes/header.php';
?>
<div class="app-shell"><?php require __DIR__.'/../includes/sidebar.php';?><main class="main">
<div class="page-head"><div><span class="eyebrow">Scenario library</span><h1>Practice simulations</h1></div></div>
<form class="panel" method="get" style="display:flex;gap:10px;margin-bottom:18px">
<input name="search" value="<?=e($search)?>" placeholder="Search scenarios" style="flex:1;padding:10px;border-radius:8px;border:1px solid #2b466a;background:#091729;color:white">
<select name="difficulty" style="padding:10px;border-radius:8px;border:1px solid #2b466a;background:#091729;color:white"><option value="">All levels</option><?php foreach($allowed as$v):?><option <?= $difficulty==$v?'selected':''?>><?=e($v)?></option><?php endforeach;?></select>
<button class="btn btn-primary">Filter</button></form>
<section class="scenario-grid">
<?php foreach($scenarios as$s):?><article class="card"><span class="badge"><?=e($s['difficulty'])?></span><h3><?=e($s['title'])?></h3><p><?=e($s['category'])?></p><p><?=e($s['description'])?></p><a class="btn btn-primary" href="simulation.php?id=<?=(int)$s['id']?>">Start simulation</a></article>
<?php endforeach;if(!$scenarios):?><div class="empty">No scenarios match your filters.</div><?php endif;?>
</section></main></div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
