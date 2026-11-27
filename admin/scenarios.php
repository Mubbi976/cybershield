<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/csrf.php';
$user=require_role(['admin']);
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_verify();
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
    $status=(string)($_POST['status']??'');
    if($id&&in_array($status,['published','draft','archived'],true)){
        $pdo->prepare('UPDATE scenarios SET status=? WHERE id=?')->execute([$status,$id]);
        audit_log($pdo,(int)$user['id'],'Changed scenario status','scenario',$id);
    }
}
$rows=$pdo->query('SELECT * FROM scenarios ORDER BY created_at DESC')->fetchAll();
require_once __DIR__.'/../includes/header.php';
?>
<div class="app-shell"><?php require __DIR__.'/../includes/sidebar.php';?><main class="main">
<div class="page-head"><h1>Scenario management</h1></div>
<section class="panel table-wrap"><table class="table"><thead><tr><th>Title</th><th>Category</th><th>Difficulty</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as$r):?><tr><td><?=e($r['title'])?></td><td><?=e($r['category'])?></td><td><?=e($r['difficulty'])?></td><td><span class="badge"><?=e($r['status'])?></span></td><td><form method="post" style="display:flex;gap:6px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="status" style="padding:7px;border-radius:6px"><option value="draft" <?=$r['status']==='draft'?'selected':''?>>draft</option><option value="published" <?=$r['status']==='published'?'selected':''?>>published</option><option value="archived" <?=$r['status']==='archived'?'selected':''?>>archived</option></select><button class="btn btn-primary btn-sm">Update</button></form></td></tr><?php endforeach;?>
</tbody></table></section></main></div><?php require_once __DIR__.'/../includes/footer.php';?>
