<?php include_once 'theme.php'; ?>
<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>

<div class="controls"> 
    <form method="post" style="display:inline">
        <button type="submit" id="night_and_day" name="toggle_theme" value="1" class="btn-theme">
            <?= isNightMode() ? '☀️ Day mode' : '🌙 Night mode' ?>
        </button>
    </form>
    <button id="btn-audio" onclick="toggleAudio()">🎵 Track on</button>
    <button id="btn-music" onclick="toggleMusic()">🎶 Music on</button>
    <button id="btn-snow" onclick="toggleSnow()">❄️ Snow on</button>
</div>

<audio id="my-audio" loop>
    <source src="music.mp3" type="audio/mpeg">
    Your browser doesn't support this file...
</audio>

    <div class="tree-container">
        <div class="tree-topper">@</div>
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
        <img src="img/spider.png" alt="Spider with magnifying glass" class="spider-img">
        <img src="img/php.png" alt="PHP image" class="php-img">
    </div>

<div class="signature">Nika 2026</div>
<?php include_once 'inc/footer.php'; ?>

<div id="snow-container"></div>
<script src="music.js"></script>
<script src="snow.js"></script>