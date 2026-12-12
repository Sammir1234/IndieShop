<?php $pageTitle = 'Каталог игр'; require BASE_PATH . '/app/Views/layouts/header.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">БИБЛИОТЕКА ПРОЕКТОВ</p>
        <h1>Каталог игр</h1>
        <p>Исследуйте независимые игровые проекты.</p>
    </div>
    <a class="button" href="/games/create">Добавить игру</a>
</div>
<?php if (!$games): ?>
    <div class="empty-state">
        <h3>Каталог пока пуст</h3>
        <p>Добавьте первую игру.</p>
    </div>
<?php else: ?>
    <div class="game-grid">
        <?php foreach ($games as $game): ?>
            <a class="game-card" href="/games/<?= (int) $game['id'] ?>">
                <?php if ($game['cover_file']): ?><img class="game-cover" src="/cover.php?file=<?= rawurlencode($game['cover_file']) ?>" alt="">
                <?php else: ?><div class="game-cover cover-placeholder">INDIE</div><?php endif; ?>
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
