const spider = document.getElementById('spider');
const spiderWish = document.getElementById('spider-wish');

if (spider && spiderWish) {
    spider.addEventListener('click', () => {
        spiderWish.classList.toggle('show');
    });
}