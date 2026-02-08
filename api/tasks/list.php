<?php
require_once __DIR__ . '/../../config/db.php';

$projectId = $_GET['project_id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE project_id = ? ORDER BY priority ASC");
$stmt->execute([$projectId]);
$tasks = $stmt->fetchAll();

header('Content-Type: application/json');
echo json_encode($tasks, JSON_UNESCAPED_UNICODE);
