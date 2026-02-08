document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById("taskList");
    if(!el) return;

    new Sortable(el, {
        animation: 150,
        handle: '.drag-handle', // ドラッグハンドル指定
        onEnd: async () => {
            const cards = [...el.children];
            const ids = cards.map((card, index) => {
                const priority = index + 1;
                card.dataset.priority = priority;
                card.querySelector('.priority').textContent = '#' + priority;
                return { id: card.dataset.id, priority };
            });

            if(window.updateTaskOrder){
                await updateTaskOrder(ids);
            }
        }
    });
});
