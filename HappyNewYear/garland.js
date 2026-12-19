document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.garland-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.garland-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const tree = document.getElementById('tree');
            if (tree) {
                tree.classList.remove('mode-random', 'mode-wave', 'mode-runner', 'mode-breathe');
                tree.classList.add(btn.dataset.mode);
            }
        });
    });
});
