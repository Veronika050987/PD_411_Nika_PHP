<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?= $title ?></title>
	<link rel="stylesheet" href="css/style.css">
	<style>
	body
	{
		font-size:22px;
	}
	</style>
</head>
<body class="<?= (($_SESSION['theme'] ?? 'day') === 'night') ? 'night-mode' : '' ?>"> 
	<!--// for themes//-->