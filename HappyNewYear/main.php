<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>

<div class="controls"> 
    <button id="btn-music" onclick="toggleMusic()">🎵 Включить трек</button>
    <button id="btn-snow" onclick="toggleSnow()">❄️ Включить снег</button>
</div>

    <div class="tree-container">
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
    </div>

<?php include_once 'inc/footer.php'; ?>

<div id="snow-container"></div>
<script src="music.js"></script>
<script src="snow.js"></script>