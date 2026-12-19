<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'day';
}

//if (isset($_GET['toggle_theme'])) {
//    $_SESSION['theme'] = ($_SESSION['theme'] === 'day') ? 'night' : 'day';

//    // ¬озвращаемс€ на ту же страницу (без параметра в URL)
//    $redirect = strtok($_SERVER['REQUEST_URI'], '?');
//    header('Location: ' . $redirect);
//    exit;
//}

if (isset($_POST['toggle_theme'])) {
    $_SESSION['theme'] = ($_SESSION['theme'] === 'day') ? 'night' : 'day';
    // redirect so F5 not to redo the theme
    $redirect = strtok($_SERVER['REQUEST_URI'], '?');
    header('Location: ' . $redirect);
    exit;
}

function isNightMode(): bool
{
    return ($_SESSION['theme'] ?? 'day') === 'night';
}
?>