<?php $pageTitle = $developer['name']; require BASE_PATH . '/app/Views/layouts/header.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">СТРАНИЦА РАЗРАБОТЧИКА</p>
        <h1><?= e($developer['name']) ?></h1>
        <p><?= nl2br(e($developer['description'] ?: 'Описание пока не добавлено.')) ?></p>
        <?php if ($developer['website']): ?>
            <a class="text-link" href="<?= e($developer['website']) ?>" target="_blank" rel="noopener noreferrer" Сайт разработчика ↗</a>
        <?php endif; ?>
    </div>
    <div class="management-actions">
        <a class="button button-secondary" href="/developers/<?= (int) $developer['id'] ?>/edit">Редактировать</a>
        <form method="post" action="/developers/<?= (int) $developer['id'] ?>/delete" onsubmit="return confirm('Удалить разработчика?')">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <button class="button button-danger" type="submit">Удалить</button>
        </form>
    </div>
</div>
<h2>Игры разработчика</h2>
<?php if (!$games): ?><p class="muted">У этого разработчика пока нет опубликованных игр.</p>
<?php else: ?>
    <div class="game-grid">
        <?php foreach ($games as $game): ?>
            <a class="game-card" href="/games/<?= (int) $game['id'] ?>">
                <div class="game-cover cover-placeholder">INDIE</div>
                <div class="game-card-body">
                    <span class="tag"><?= e($game['genre'] ?: 'Инди-игра') ?></span>
                    <h3><?= e($game['title']) ?></h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
