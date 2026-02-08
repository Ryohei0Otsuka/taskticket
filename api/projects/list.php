<?php
require_once __DIR__ . '/../../config/db.php';

$stmt = $pdo->query("SELECT * FROM projects ORDER BY id");
$projects = $stmt->fetchAll();

// 各プロジェクトの全タスク完了判定
foreach($projects as &$p){
    $stmt2 = $pdo->prepare("SELECT COUNT(*) AS total, SUM(status='完了') AS done FROM tasks WHERE project_id=?");
    $stmt2->execute([$p['id']]);
    $counts = $stmt2->fetch();
    $p['allDone'] = ($counts['total'] > 0 && $counts['total'] == $counts['done']);
}
unset($p);

header('Content-Type: application/json');
echo json_encode($projects, JSON_UNESCAPED_UNICODE);
