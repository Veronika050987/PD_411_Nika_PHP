const phpBall = document.getElementById('php-ball');
const phpWish = document.getElementById('php-wish');
if (phpBall && phpWish) {
    phpBall.addEventListener('click', () => {
        phpWish.classList.toggle('show');
    });
}