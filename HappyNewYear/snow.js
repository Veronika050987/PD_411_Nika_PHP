let snowInterval = null;
let isSnowing = false;

function toggleSnow()
{
    const btn = document.getElementById('btn-snow');
    const container = document.getElementById('snow-container');

    if (!isSnowing)
    {
        isSnowing = true;
        btn.classList.add('active');
        btn.textContent = '❄️ Выключить снег';

        snowInterval = setInterval(() => {
            createSnowflake();
        }, 100);
    }
    else
    {
        isSnowing = false;
        btn.classList.remove('active');
        btn.textContent = '❄️ Включить снег';
        clearInterval(snowInterval);

        container.innerHTML = '';
    }
}

function createSnowflake()
{
    const container = document.getElementById('snow-container');

    const flake = document.createElement('div');
    flake.classList.add('snowflake');

    const symbols = ['❅', '❆', '❄', '✧', '•'];
    flake.textContent = symbols[Math.floor(Math.random() * symbols.length)];

    // Случайная позиция по горизонтали (0-100% ширины экрана)
    flake.style.left = Math.random() * 100 + 'vw';

    // Случайный размер (от 10px до 25px)
    const size = Math.random() * 15 + 10;
    flake.style.fontSize = size + 'px';

    // Случайная длительность падения (от 3 до 7 секунд)
    const duration = Math.random() * 4 + 3;
    flake.style.animationDuration = duration + 's';

    // Случайная прозрачность (от 0.4 до 1)
    flake.style.opacity = Math.random() * 0.6 + 0.4;

    container.appendChild(flake);

    setTimeout(() =>
    {
        flake.remove();
    }, duration * 1000);
}