<?php $pageTitle = 'Разработчики'; require BASE_PATH . '/app/Views/layouts/header.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">АВТОРЫ ПРОЕКТОВ</p>
        <h1>Разработчики</h1>
        <p>Независимые авторы и небольшие игровые студии.</p>
    </div>
    <a class="button" href="/developers/create">Добавить разработчика</a>
</div>
<?php if (!$developers): ?>
    <div class="empty-state">
        <h3>Разработчиков пока нет</h3>
        <p>Добавьте первого разработчика.</p>
    </div>
<?php else: ?>
    <div class="developer-grid">
        <?php foreach ($developers as $developer): ?>
            <a class="developer-card" href="/developers/<?= (int) $developer['id'] ?>">
                <div class="developer-avatar"><?= e(mb_strtoupper(mb_substr($developer['name'], 0, 1))) ?></div>
                <div>
                    <h3><?= e($developer['name']) ?></h3>
                    <p><?= (int) $developer['games_count'] ?> игр</p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
