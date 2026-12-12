<?php $pageTitle = 'Главная'; require BASE_PATH . '/app/Views/layouts/header.php'; ?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">ПЛАТФОРМА НЕЗАВИСИМЫХ ИГР</p>
        <h1>Открывай новые миры.<br><span>Поддерживай инди.</span></h1>
        <p class="hero-text">Каталог независимых игровых проектов, страницы разработчиков и удобное скачивание игровых сборок.</p>
        <a class="button" href="/games">Перейти в каталог</a>
    </div>
</section>
<div class="section-heading">
    <div>
        <p class="eyebrow">ПОСЛЕДНИЕ ПУБЛИКАЦИИ</p>
        <h2>Новые игры</h2>
    </div>
    <a class="text-link" href="/games">Весь каталог →</a>
</div>
<?php if (!$games): ?>
    <div class="empty-state">
        <h3>Пока нет опубликованных игр</h3>
        <p>Добавьте первый проект, чтобы наполнить каталог.</p>
        <a href="/games/create" class="button">Добавить игру</a>
    </div>
<?php else: ?>
    <div class="game-grid">
        <?php foreach ($games as $game): ?>
            <a class="game-card" href="/games/<?= (int) $game['id'] ?>">
                <?php if ($game['cover_file']): ?>
                    <img class="game-cover" src="/cover.php?file=<?= rawurlencode($game['cover_file']) ?>" alt="">
                <?php else: ?>
                    <div class="game-cover cover-placeholder">INDIE</div>
                <?php endif; ?>
                <div class="game-card-body">
                    <span class="tag"><?= e($game['genre'] ?: 'Инди-игра') ?></span>
                    <h3><?= e($game['title']) ?></h3>
                    <p><?= e($game['developer_name']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
