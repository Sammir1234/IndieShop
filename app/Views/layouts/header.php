<?php $flash = take_flash(); ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'IndieShop') ?> — IndieShop</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="/">Indie<span>Shop</span></a>
        <nav>
            <a href="/">Главная</a>
            <a href="/games">Каталог игр</a>
            <a href="/developers">Разработчики</a>
        </nav>
        <a class="button button-small" href="/games/create">Опубликовать игру</a>
    </div>
</header>
<main class="container main-content">
<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
