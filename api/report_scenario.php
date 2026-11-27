<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../includes/csrf.php';
$user=require_role(['student']);
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed.');}
csrf_verify();
$scenarioId=filter_input(INPUT_POST,'scenario_id',FILTER_VALIDATE_INT);
$reason=trim((string)($_POST['report_reason']??''));
$details=trim((string)($_POST['report_details']??''));
if(!$scenarioId||strlen($reason)<3||strlen($reason)>100){http_response_code(400);exit('Invalid report.');}
$stmt=db()->prepare('INSERT INTO user_reports (user_id,scenario_id,report_reason,report_details,status) VALUES (?, ?, ?, ?, "pending")');
$stmt->execute([(int)$user['id'],$scenarioId,$reason,$details]);
redirect('/cybershield/student/results.php');
