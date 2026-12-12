<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>

    <button id="btn-music" onclick="toggleMusic()">🎵 Включить трек</button>

    <div class="tree-container">
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
    </div>

<?php include_once 'inc/footer.php'; ?>

<script src="music.js"></script>