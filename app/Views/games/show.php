<?php $pageTitle = $game['title']; require BASE_PATH . '/app/Views/layouts/header.php'; ?>
<div class="detail-layout">
    <div>
        <?php if ($game['cover_file']): ?><img class="detail-cover" src="/cover.php?file=<?= rawurlencode($game['cover_file']) ?>" alt="">
        <?php else: ?><div class="detail-cover cover-placeholder">INDIE GAME</div><?php endif; ?>
    </div>
    <section class="detail-info">
        <p class="eyebrow"><?= e($game['genre'] ?: 'ИНДИ-ИГРА') ?></p>
        <h1><?= e($game['title']) ?></h1>
        <p class="muted">Разработчик: <a href="/developers/<?= (int) $game['developer_id'] ?>"><?= e($game['developer_name']) ?></a></p>
        <p><?= nl2br(e($game['description'])) ?></p>
        <dl class="spec-list">
            <div><dt>Платформа</dt><dd><?= e($game['platform'] ?: 'Не указана') ?></dd></div>
            <div><dt>Версия</dt><dd><?= e($game['version'] ?: 'Не указана') ?></dd></div>
            <div><dt>Системные требования</dt><dd><?= nl2br(e($game['requirements'] ?: 'Не указаны')) ?></dd></div>
        </dl>
        <a class="button" href="/games/<?= (int) $game['id'] ?>/download">Скачать игру</a>
        <div class="management-actions">
            <a class="button button-secondary" href="/games/<?= (int) $game['id'] ?>/edit">Редактировать</a>
            <form method="post" action="/games/<?= (int) $game['id'] ?>/delete" onsubmit="return confirm('Удалить игру?')">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <button class="button button-danger" type="submit">Удалить</button>
            </form>
        </div>
    </section>
</div>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
