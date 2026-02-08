<?php
require_once __DIR__ . '/../config/db.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>タスチケ - プロジェクト一覧</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <!-- タイトルにトップページリンク -->
    <h1><a href="index.php" class="title-link">タスチケ</a></h1>
</header>

<main>
    <!-- タブ切替 -->
    <div class="tab-buttons">
        <button data-tab="incomplete" class="active">未完プロジェクト</button>
        <button data-tab="complete">完了プロジェクト</button>
    </div>

    <!-- プロジェクト追加フォーム -->
    <div class="project-add">
        <input type="text" id="newProject" placeholder="新しいプロジェクト名">
        <button id="addProjectBtn">追加</button>
    </div>

    <!-- プロジェクト一覧 -->
    <div id="projectList" class="project-list"></div>
</main>

<script src="js/ajax.js"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {

    const tabButtons = document.querySelectorAll('.tab-buttons button');

    // タブ切り替え処理
    tabButtons.forEach(btn => {
        btn.onclick = () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            loadProjects(btn.dataset.tab);
        };
    });

    // プロジェクト一覧ロード（タブ対応）
    async function loadProjects(tab='incomplete') {
        const res = await fetch('../api/projects/list.php');
        const projects = await res.json();

        const list = document.getElementById('projectList');
        list.innerHTML = '';

        projects.forEach(p => {
            // タブで表示をフィルタ
            if(tab === 'incomplete' && p.allDone) return;
            if(tab === 'complete' && !p.allDone) return;

            const div = document.createElement('div');
            div.className = 'project-card';
            div.textContent = p.name;

            if(p.allDone) div.innerHTML += ' ✅';

            div.onclick = () => {
                window.location.href = `project.php?project_id=${p.id}`;
            };
            list.appendChild(div);
        });
    }

    window.loadProjects = loadProjects;
    await loadProjects();

    // プロジェクト追加
    document.getElementById('addProjectBtn').onclick = async () => {
        const name = document.getElementById('newProject').value.trim();
        if(!name) return alert('プロジェクト名を入力してください');
        await addProject(name);
        document.getElementById('newProject').value = '';
    };
});
</script>
</body>
</html>
