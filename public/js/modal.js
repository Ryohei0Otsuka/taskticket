let currentTaskId = null;

const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modal-title');
const modalDesc = document.getElementById('modal-desc');
const modalStatus = document.getElementById('modal-status');
const modalSaveBtn = document.getElementById('modal-save');

// --------------------
// モーダルを開く
// --------------------
function openModal(taskId) {
    currentTaskId = taskId;
    const task = window.tasks.find(t => t.id == taskId);
    if (!task) return;

    modalTitle.textContent = task.title;
    modalDesc.value = task.description || '';
    modalStatus.value = task.status;

    modal.style.display = 'flex';
}

// --------------------
// モーダルを閉じる
// --------------------
function closeModal(e) {
    if (e && e.target !== modal) return;
    modal.style.display = 'none';
    currentTaskId = null;
}

// --------------------
// 保存（非同期完全対応）
// --------------------
modalSaveBtn.addEventListener('click', async () => {
    if (!currentTaskId) return;

    modalSaveBtn.disabled = true;

    const status = modalStatus.value;
    const description = modalDesc.value;

    const res = await postJSON('../api/tasks/update_status.php', {
        id: currentTaskId,
        status,
        description
    });

    modalSaveBtn.disabled = false;

    if (!res.success) {
        alert('保存失敗');
        return;
    }

    // 🔥 ここが重要：画面を再同期
    await loadTasks(projectId);

    closeModal();
});

// --------------------
// 削除
// --------------------
async function deleteModalTask() {
    if (!currentTaskId) return;

    if (!confirm('削除しますか？')) return;

    await deleteTask(currentTaskId, projectId);
    closeModal();
}
