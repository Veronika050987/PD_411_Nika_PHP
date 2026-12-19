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

<div class="controls garland-controls">
    <button class="garland-btn active" data-mode="mode-random">✨ Discordantly</button>
    <button class="garland-btn" data-mode="mode-wave">🌊 Wave</button>
    <button class="garland-btn" data-mode="mode-runner">🏃 Light</button>
    <button class="garland-btn" data-mode="mode-breathe">🕯️ Attenuation</button>
</div>

<audio id="my-audio" loop>
    <source src="music.mp3" type="audio/mpeg">
    Your browser doesn't support this file...
</audio>

    <div class="tree-container mode-random" id="tree">
        <div class="tree-topper">@</div>
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
        <img src="img/spider.png" alt="Spider with magnifying glass" class="spider-img" id="spider" title="Click me!">

        <div class="spider-wish" id="spider-wish">
            <?= "Caught you clicking! 🕷️🎄
                Happy New Year! Wishing you a 2027 filled with cool discoveries, 
                great energy, and dreams coming true! ✨ ✨ ✨" ?>
        </div>
        <img src="img/php.png" alt="PHP image" class="php-img" id="php-ball" title="Click me!">

        <div class="php-wish" id="php-wish">
        <?= "Happy New Year! 🎄<br>A little holiday cheer. May 2027 bring you cool projects, 
                awesome memories, and everything you’re secretly wishing for! ✨ ✨ ✨" ?>
</div>
    </div>

<div class="signature">Nika 2026</div>
<?php include_once 'inc/footer.php'; ?>

<div id="snow-container"></div>
<script src="music.js"></script>
<script src="snow.js"></script>
<script src="garland.js"></script>
<script src="spider.js"></script>
<script src="ball.js"></script>