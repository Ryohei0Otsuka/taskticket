<?php
require_once __DIR__ . '/../../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['ids']) || !is_array($data['ids'])) {
    echo json_encode(['success' => false, 'message' => '不正なデータ']);
    exit;
}

try {
    $pdo->beginTransaction();

    foreach ($data['ids'] as $item) {
        if (!isset($item['id'], $item['priority'])) continue;

        $stmt = $pdo->prepare(
            "UPDATE tasks SET priority = ? WHERE id = ?"
        );
        $stmt->execute([
            (int)$item['priority'],
            (int)$item['id']
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
