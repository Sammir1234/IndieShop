<?php
$isEdit = $game !== null;
$pageTitle = $isEdit ? 'Редактирование игры' : 'Добавление игры';
require BASE_PATH . '/app/Views/layouts/header.php';
?>
<div class="form-wrap">
    <p class="eyebrow">ПУБЛИКАЦИЯ ПРОЕКТА</p>
    <h1><?= $isEdit ? 'Редактирование игры' : 'Новая игра' ?></h1>
    <form class="form-card" method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <label>Название игры *
            <input name="title" maxlength="150" required value="<?= e($game['title'] ?? '') ?>">
        </label>
        <label>Разработчик *
            <select name="developer_id" required>
                <option value="">Выберите разработчика</option>
                <?php foreach ($developers as $developer): ?>
                    <option value="<?= (int) $developer['id'] ?>"<?= (int) ($game['developer_id'] ?? 0) === (int) $developer['id'] ? 'selected' : '' ?>><?= e($developer['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (!$developers): ?>
            <p class="form-hint">Сначала <a href="/developers/create">добавьте разработчика</a>.
            </p>
        <?php endif; ?>
        <label>Описание *
            <textarea name="description" rows="5" required><?= e($game['description'] ?? '') ?></textarea>
        </label>
        <div class="form-row">
            <label>Жанр<input name="genre" value="<?= e($game['genre'] ?? '') ?>" placeholder="Приключение"></label>
            <label>Платформа<input name="platform" value="<?= e($game['platform'] ?? '') ?>" placeholder="Windows, Linux"></label>
        </div>
        <div class="form-row">
            <label>Версия<input name="version" value="<?= e($game['version'] ?? '') ?>" placeholder="1.0.0"></label>
            <label>Системные требования<input name="requirements" value="<?= e($game['requirements'] ?? '') ?>" placeholder="4 GB RAM, 2 GB свободного места"></label>
        </div>
        <label>Игровой архив <?= $isEdit ? '(необязательно, если не нужно заменить)' : '*' ?>
            <input type="file" name="game_file" accept=".zip,.7z,.rar" <?= $isEdit ? '' : 'required' ?>>
            <span class="form-hint">Допустимые форматы: ZIP, 7Z, RAR. Файл хранится вне публичного каталога.</span>
        </label>
        <label>Обложка (необязательно)
            <input type="file" name="cover_file" accept=".jpg,.jpeg,.png,.webp">
            <span class="form-hint">Форматы: JPG, PNG, WEBP.</span>
        </label>
        <div class="form-actions">
            <button class="button" type="submit"><?= $isEdit ? 'Сохранить изменения' : 'Опубликовать игру' ?></button>
            <a class="text-link" href="/games">Отмена</a>
        </div>
    </form>
</div>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
