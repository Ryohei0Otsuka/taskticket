// -----------------------------------
// 共通 fetch POST ヘルパー
// -----------------------------------
async function postJSON(url, data) {
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    return await res.json();
}

// -----------------------------------
// プロジェクト関連
// -----------------------------------
async function addProject(name) {
    const res = await postJSON('../api/projects/create.php', { name });
    if(res.success) {
        // 現在選択中のタブを取得
        const activeTab = document.querySelector('.tab-buttons button.active');
        const tab = activeTab ? activeTab.dataset.tab : 'incomplete';
        await loadProjects(tab);
    } else {
        alert(res.message || 'プロジェクト追加失敗');
    }
}

// タブ対応プロジェクト読み込み
async function loadProjects(tab='incomplete') {
    const res = await fetch('../api/projects/list.php');
    const projects = await res.json();
    const list = document.getElementById('projectList');
    if(!list) return;
    list.innerHTML = '';

    // 未完プロジェクト数をカウントしてタブに表示
    const incompleteCount = projects.filter(p => !p.allDone).length;
    const incompleteTab = document.querySelector('button[data-tab="incomplete"]');
    if(incompleteTab) incompleteTab.setAttribute('data-count', incompleteCount);

    projects.forEach(p => {
        // タブで表示をフィルタ
        if(tab === 'incomplete' && p.allDone) return;
        if(tab === 'complete' && !p.allDone) return;

        const div = document.createElement('div');
        div.className = 'project-card';
        if(p.allDone) div.classList.add('completed');

        div.textContent = p.name;
        if(p.allDone) div.innerHTML += ' ✅';

        div.onclick = () => {
            window.location.href = `project.php?project_id=${p.id}`;
        };
        list.appendChild(div);
    });
}

// -----------------------------------
// タスク関連
// -----------------------------------
async function addTask(projectId, title, description) {
    const res = await postJSON('../api/tasks/create.php', { project_id: projectId, title, description });
    if(res.success) {
        await loadTasks(projectId);
    } else {
        alert(res.message || 'タスク追加失敗');
    }
}

async function loadTasks(projectId) {
    const res = await fetch(`../api/tasks/list.php?project_id=${projectId}`);
    const tasks = await res.json();
    const taskList = document.getElementById('taskList');
    if(!taskList) return;
    taskList.innerHTML = '';

    tasks.forEach(task => {
        const div = document.createElement('div');
        div.className = 'card';
        div.dataset.id = task.id;
        div.dataset.priority = task.priority;

        div.innerHTML = `
            <div class="drag-handle">≡</div>
            <div class="priority">#${task.priority}</div>
            <div class="title">${task.title}</div>
            <span class="status ${task.status}">${task.status}</span>
        `;
        div.onclick = () => openModal(task.id);
        taskList.appendChild(div);
    });

    // tasks 配列更新（モーダルなどで利用）
    window.tasks = tasks;
}

// タスク状態変更
async function updateTaskStatus(id, status) {
    const res = await postJSON('../api/tasks/update_status.php', { id, status });
    if(res.success) {
        const taskCard = document.querySelector(`.card[data-id="${id}"]`);
        if(taskCard) {
            const statusSpan = taskCard.querySelector('.status');
            statusSpan.textContent = status;
            statusSpan.className = 'status ' + status;
        }
    } else {
        alert(res.message || '状態変更失敗');
    }
}

// タスク削除
async function deleteTask(id, projectId) {
    if(!confirm('本当に削除しますか？')) return;
    const res = await postJSON('../api/tasks/delete.php', { id });
    if(res.success) {
        await loadTasks(projectId);
    } else {
        alert(res.message || '削除失敗');
    }
}

// -----------------------------------
// 並び替え反映（drag.js と組み合わせ）
// -----------------------------------
async function updateTaskOrder(ids) {
    const res = await postJSON('../api/tasks/update_order.php', { ids });
    if(!res.success) alert('並び替え保存失敗');
}

// -----------------------------------
// タブ切替処理
// -----------------------------------
function setupProjectTabs() {
    const tabs = document.querySelectorAll('.tab-buttons button');
    tabs.forEach(tab => {
        tab.addEventListener('click', async () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            await loadProjects(tab.dataset.tab);
        });
    });
}

// -----------------------------------
// 初期化
// -----------------------------------
document.addEventListener('DOMContentLoaded', () => {
    setupProjectTabs();
    loadProjects();
});
