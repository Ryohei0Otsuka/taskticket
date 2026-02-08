<?php
require_once __DIR__ . '/../config/db.php';

$projectId = $_GET['project_id'] ?? 1;

// プロジェクト一覧取得（セレクト用）
$stmt = $pdo->query("SELECT * FROM projects ORDER BY id");
$projects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>タスチケ - プロジェクト</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
  <h1><a href="index.php" class="title-link">タスチケ</a></h1>
  <div class="project-header-controls">
    <button onclick="window.location.href='index.php'">ホーム</button>
    <form method="get" class="project-select-form">
      <select name="project_id" onchange="this.form.submit()">
        <?php foreach($projects as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $p['id']==$projectId?'selected':'' ?>>
            <?= htmlspecialchars($p['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</header>

<main>
  <!-- タスク追加フォーム -->
  <div class="task-add">
    <input type="text" id="newTitle" placeholder="タスク名" maxlength="50">
    <textarea id="newDesc" placeholder="作業手順" maxlength="500"></textarea>
    <button id="addTaskBtn">追加</button>
  </div>

  <!-- タスクリスト -->
  <div id="taskList" class="task-list"></div>
</main>

<!-- ===== モーダル ===== -->
<div id="modal" class="modal" onclick="closeModal(event)">
  <div class="modal-content">
    <h2 id="modal-title"></h2>

    <!-- 作業手順：1つだけ -->
    <textarea
      id="modal-desc"
      rows="5"
      style="
        width:100%;
        padding:10px;
        border-radius:10px;
        background:#0d0d0d;
        color:#fff;
        border:none;
      "
    ></textarea>

    <select id="modal-status">
      <option value="未完">未完</option>
      <option value="進行中">進行中</option>
      <option value="保留">保留</option>
      <option value="完了">完了</option>
    </select>

    <button id="modal-save">保存</button>
    <button onclick="deleteModalTask()">削除</button>
    <button onclick="closeModal()">閉じる</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="js/ajax.js"></script>
<script src="js/modal.js"></script>
<script src="js/drag.js"></script>

<script>
const projectId = <?= (int)$projectId ?>;

document.addEventListener('DOMContentLoaded', async () => {

    await loadTasks(projectId);

    document.getElementById('addTaskBtn').onclick = async () => {
        const title = document.getElementById('newTitle').value.trim();
        const desc = document.getElementById('newDesc').value.trim();
        if (!title) return alert('タスク名を入力してください');

        await addTask(projectId, title, desc);
        document.getElementById('newTitle').value = '';
        document.getElementById('newDesc').value = '';
    };
});
</script>

</body>
</html>
