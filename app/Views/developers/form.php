<?php
$isEdit = $developer !== null;
$pageTitle = $isEdit ? 'Редактирование разработчика' : 'Новый разработчик';
require BASE_PATH . '/app/Views/layouts/header.php';
?>
<div class="form-wrap">
    <p class="eyebrow">ПРОФИЛЬ АВТОРА</p><h1><?= $isEdit ? 'Редактирование разработчика' : 'Добавление разработчика' ?></h1>
    <form class="form-card" method="post" action="<?= e($formAction) ?>">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <label>Название или имя разработчика *
            <input name="name" required maxlength="150" value="<?= e($developer['name'] ?? '') ?>">
        </label>
        <label>Описание
            <textarea name="description" rows="5"><?= e($developer['description'] ?? '') ?></textarea>
        </label>
        <label>Сайт
            <input type="url" name="website" placeholder="https://example.com" value="<?= e($developer['website'] ?? '') ?>">
        </label>
        <div class="form-actions">
            <button class="button" type="submit"><?= $isEdit ? 'Сохранить' : 'Добавить разработчика' ?></button>
            <a class="text-link" href="/developers">Отмена</a></div>
    </form>
</div>
<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
