<?php include_once 'data.php'; ?>
<?php include_once 'inc/header.php'; ?>
    <h1><?= $title; ?></h1>
    <div class="tree-container">
        <?php
        renderTree(5)
        ?>
        <div class="trunk"></div>
    </div>

<?php include_once 'inc/footer.php'; ?>