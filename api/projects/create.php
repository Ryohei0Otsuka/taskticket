<?php
require_once __DIR__ . '/../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'] ?? '';

if (!$name) {
    echo json_encode(['success' => false, 'message' => 'プロジェクト名が必要です']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO projects (name) VALUES (?)");
$stmt->execute([$name]);

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
