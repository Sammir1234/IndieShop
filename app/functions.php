<?php

declare(strict_types=1);

/*Экранирование пользовательских и полученных из БД значений перед выводом в HTML.*/
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/*Подготовка и подключение PHP-шаблона.*/
function render_view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require BASE_PATH . '/app/Views/' . $template . '.php';
}

/*Перенаправление браузера на другую страницу.*/
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/*Создание CSRF-токена для защиты POST-форм.*/
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/*Проверка CSRF-токена, отправленного вместе с формой.*/
function require_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';

    if (!is_string($submitted) || !hash_equals($_SESSION['_csrf'] ?? '', $submitted)) {
        http_response_code(419);
        exit('Срок действия формы истёк. Вернитесь назад и повторите действие.');
    }
}

/*Сохранение одноразового уведомления для следующей страницы.*/
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/*Получение уведомления с одновременным удалением из сессии.*/
function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}
