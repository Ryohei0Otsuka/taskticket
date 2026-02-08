<?php
require_once __DIR__ . '/../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$projectId = $data['project_id'] ?? 0;
$title = $data['title'] ?? '';
$description = $data['description'] ?? '';
$status = $data['status'] ?? '未完';

if (!$projectId || !$title) {
    echo json_encode(['success' => false, 'message' => 'プロジェクトIDとタイトルが必要です']);
    exit;
}

// 現在の最大priorityを取得
$stmt = $pdo->prepare("SELECT COALESCE(MAX(priority),0) AS max_priority FROM tasks WHERE project_id = ?");
$stmt->execute([$projectId]);
$maxPriority = $stmt->fetch()['max_priority'];

$stmt = $pdo->prepare("INSERT INTO tasks (project_id, title, description, status, priority) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$projectId, $title, $description, $status, $maxPriority + 1]);

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
