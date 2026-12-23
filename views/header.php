<?php $user = Auth::user(); $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> — Конференции.РФ</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body class="d-flex flex-column min-vh-100">
<header class="site-header">
    <div class="d-flex align-items-center justify-content-between">
        <a class="brand" href="index.php"><img src="assets/img/brand.svg" alt="" width="36" height="36"><span>Конференции<b>.РФ</b></span></a>
        <button class="burger" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Меню"><span></span><span></span><span></span></button>
    </div>
    <nav class="collapse" id="menu">
        <a class="menu-link <?= $page === 'index.php' ? 'active' : '' ?>" href="index.php">Главная</a>
        <?php if (!$user): ?>
            <a class="menu-link <?= $page === 'login.php' ? 'active' : '' ?>" href="login.php">Вход</a>
            <a class="menu-link <?= $page === 'register.php' ? 'active' : '' ?>" href="register.php">Регистрация</a>
        <?php else: ?>
            <?php if (Auth::isAdmin()): ?>
                <a class="menu-link <?= $page === 'admin.php' ? 'active' : '' ?>" href="admin.php">Панель администратора</a>
            <?php else: ?>
                <a class="menu-link <?= $page === 'applications.php' ? 'active' : '' ?>" href="applications.php">Мои заявки</a>
                <a class="menu-link <?= $page === 'new.php' ? 'active' : '' ?>" href="new.php">Забронировать</a>
            <?php endif ?>
            <form action="logout.php" method="post">
                <?= csrf_field() ?>
                <button class="menu-link">Выйти</button>
            </form>
        <?php endif ?>
    </nav>
</header>
<main class="<?= $page === 'index.php' ? '' : 'p-3 ' ?>flex-grow-1 page-enter">
