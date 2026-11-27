<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/functions.php';
$user=require_role(['admin','instructor']);
$rows=db()->query('SELECT u.full_name,u.role,s.title,a.score,a.maximum_score,a.percentage,a.status,a.completed_at FROM attempts a JOIN users u ON u.id=a.user_id JOIN scenarios s ON s.id=a.scenario_id ORDER BY a.completed_at DESC')->fetchAll();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="cybershield_attempt_report.csv"');
$out=fopen('php://output','w');
fputcsv($out,['Student','Role','Scenario','Score','Maximum','Percentage','Status','Completed']);
foreach($rows as$r){fputcsv($out,[neutralize_csv_formula($r['full_name']),neutralize_csv_formula($r['role']),neutralize_csv_formula($r['title']),$r['score'],$r['maximum_score'],$r['percentage'],$r['status'],$r['completed_at']]);}
fclose($out);
