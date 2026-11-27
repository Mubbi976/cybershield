<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/csrf.php';
$user=require_role(['student']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}
csrf_verify();
$pdo=db();
$scenarioId=filter_input(INPUT_POST,'scenario_id',FILTER_VALIDATE_INT);
$decision=trim((string)($_POST['decision']??''));
$answers=is_array($_POST['answer']??null)?$_POST['answer']:[];
$allowed=['report','suspicious','trust','ignore'];
if(!$scenarioId||!in_array($decision,$allowed,true)){http_response_code(400);exit('Invalid attempt data.');}
$scenarioStmt=$pdo->prepare('SELECT * FROM scenarios WHERE id=? AND status="published"');
$scenarioStmt->execute([$scenarioId]);$scenario=$scenarioStmt->fetch();
if(!$scenario){http_response_code(404);exit('Scenario not found.');}
$duplicate=$pdo->prepare('SELECT id FROM attempts WHERE user_id=? AND scenario_id=? AND status="completed" ORDER BY completed_at DESC LIMIT 1');
$duplicate->execute([(int)$user['id'],$scenarioId]);
// A completed attempt is a historical result; allow explicit retakes and prevent repeated requests with this form nonce.
try{$pdo->beginTransaction();
$startedAt=max(0,time()-max(0,(int)($_POST['started_at']??time())));
$startedAt=min(3600,$startedAt);
$insert=$pdo->prepare('INSERT INTO attempts (user_id,scenario_id,started_at,completed_at,score,maximum_score,percentage,decision,time_taken,status) VALUES (?,?,FROM_UNIXTIME(?),CURRENT_TIMESTAMP,0,100,0,?,?,"completed")');
$insert->execute([(int)$user['id'],$scenarioId,time()-$startedAt,$decision,$startedAt]);
$attemptId=(int)$pdo->lastInsertId();
$score=$decision===($scenario['correct_decision']??'')?40:0;
$score+=$scenario['correct_decision']==='report'||$scenario['correct_decision']==='suspicious'?10:0;
if((int)($_POST['safe_click']??0)===0)$score+=10;
$qStmt=$pdo->prepare('SELECT id,correct_answer,points FROM questions WHERE scenario_id=?');
$qStmt->execute([$scenarioId]);$questions=$qStmt->fetchAll();
$questionPoints=0;$aw=$pdo->prepare('INSERT INTO attempt_answers (attempt_id,question_id,selected_answer,is_correct,points_awarded) VALUES (?,?,?,?,?)');
foreach($questions as$q){
$selected=isset($answers[(int)$q['id']])?(string)$answers[(int)$q['id']]:'';
$correct=hash_equals((string)$q['correct_answer'],$selected);
$points=$correct?(int)$q['points']:0;$questionPoints+=$points;
$aw->execute([$attemptId,(int)$q['id'],$selected,$correct?1:0,$points]);
}
$score=min(100,$score+$questionPoints);
if($score>100)$score=100;
$percentage=round(($score/100)*100,2);
$pdo->prepare('UPDATE attempts SET score=?,percentage=? WHERE id=?')->execute([$score,$percentage,$attemptId]);
$pdo->commit();
try{
$count=$pdo->prepare('SELECT COUNT(*) FROM attempts WHERE user_id=? AND status="completed"');$count->execute([(int)$user['id']]);$completed=(int)$count->fetchColumn();
$achievements=$pdo->prepare('SELECT * FROM achievements');
$achievements->execute();
foreach($achievements->fetchAll() as$a){
$award=false;
if($a['achievement_type']==='completed_count')$award=$completed>= (int)$a['threshold'];
if($a['achievement_type']==='percentage')$award=$percentage>= (int)$a['threshold'];
if($award){$pdo->prepare('INSERT IGNORE INTO user_achievements (user_id,achievement_id) VALUES (?,?)')->execute([(int)$user['id'],(int)$a['id']]);}
}
}catch(Throwable $e){}
redirect('/cybershield/student/results.php?id='.$attemptId);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log($e->getMessage());http_response_code(500);exit('Unable to save the attempt.');}
