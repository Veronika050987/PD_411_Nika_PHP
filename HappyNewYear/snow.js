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
        btn.textContent = '❄️ Snow off';

        snowInterval = setInterval(() => {
            createSnowflake();
        }, 100);
    }
    else
    {
        isSnowing = false;
        btn.classList.remove('active');
        btn.textContent = '❄️ Snow on';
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

    // random horizontal position (0-100% screen width)
    flake.style.left = Math.random() * 100 + 'vw';

    //random size (10px - 25px)
    const size = Math.random() * 15 + 10;
    flake.style.fontSize = size + 'px';

    //random fall duration (3 - 7 sec)
    const duration = Math.random() * 4 + 3;
    flake.style.animationDuration = duration + 's';

    //random opacity (0.4 - 1)
    flake.style.opacity = Math.random() * 0.6 + 0.4;

    container.appendChild(flake);

    setTimeout(() =>
    {
        flake.remove();
    }, duration * 1000);
}