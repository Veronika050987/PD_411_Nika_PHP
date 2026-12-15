<?php include_once 'theme.php'; ?>
<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>

<div class="controls"> 
    <form method="post" style="display:inline">
        <button type="submit" id="night_and_day" name="toggle_theme" value="1" class="btn-theme">
            <?= isNightMode() ? '☀️ Дневной режим' : '🌙 Ночной режим' ?>
        </button>
    </form>
    <button id="btn-audio" onclick="toggleAudio()">🎵 Включить трек</button>
    <button id="btn-music" onclick="toggleMusic()">🎶 Включить музыку</button>
    <button id="btn-snow" onclick="toggleSnow()">❄️ Включить снег</button>
</div>

<audio id="my-audio" loop>
    <source src="music.mp3" type="audio/mpeg">
    Ваш браузер не поддерживает аудио.
</audio>

    <div class="tree-container">
        <div class="tree-topper">@</div>
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
        <img src="img/spider.png" alt="Spider with magnifying glass" class="spider-img">
        <img src="img/php.png" alt="Cat programmer" class="php-img">
    </div>

<div class="signature">Nika 2026</div>
<?php include_once 'inc/footer.php'; ?>

<div id="snow-container"></div>
<script src="music.js"></script>
<script src="snow.js"></script>