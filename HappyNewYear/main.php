<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>

<div class="controls"> 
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
        <img src="img/cat.png" alt="Cat programmer" class="cat-img">
    </div>

<div class="signature">Nika 2026</div>
<?php include_once 'inc/footer.php'; ?>

<div id="snow-container"></div>
<script src="music.js"></script>
<script src="snow.js"></script>