<?php
require_once __DIR__ . '/../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? 0;
$status = $data['status'] ?? null;
$description = $data['description'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'タスクIDが必要です'
    ]);
    exit;
}

try {
    if ($status !== null && $description !== null) {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET status = ?, description = ? WHERE id = ?"
        );
        $stmt->execute([$status, $description, $id]);

    } elseif ($status !== null) {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET status = ? WHERE id = ?"
        );
        $stmt->execute([$status, $id]);

    } elseif ($description !== null) {
        $stmt = $pdo->prepare(
            "UPDATE tasks SET description = ? WHERE id = ?"
        );
        $stmt->execute([$description, $id]);
    }

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
