<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/functions.php';
require BASE_PATH . '/config/database.php';

/*
 Автоматическая загрузка классов контроллеров и моделей.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $filePath = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($filePath)) {
        require $filePath;
    }
});

use App\Controllers\DeveloperController;
use App\Controllers\GameController;
use App\Controllers\HomeController;

/*
 Таблица маршрутов: HTTP-метод, адрес, контроллер и его метод.
 Числовые параметры в адресах передаются в соответствующий метод контроллера.
*/
$routes = [
    ['GET',  '/',                              HomeController::class,      'index'],
    ['GET',  '/games',                         GameController::class,      'index'],
    ['GET',  '/games/create',                  GameController::class,      'create'],
    ['POST', '/games',                         GameController::class,      'store'],
    ['GET',  '/games/{id}',                    GameController::class,      'show'],
    ['GET',  '/games/{id}/edit',               GameController::class,      'edit'],
    ['POST', '/games/{id}/update',             GameController::class,      'update'],
    ['POST', '/games/{id}/delete',             GameController::class,      'delete'],
    ['GET',  '/games/{id}/download',           GameController::class,      'download'],
    ['GET',  '/developers',                    DeveloperController::class, 'index'],
    ['GET',  '/developers/create',             DeveloperController::class, 'create'],
    ['POST', '/developers',                    DeveloperController::class, 'store'],
    ['GET',  '/developers/{id}',               DeveloperController::class, 'show'],
    ['GET',  '/developers/{id}/edit',          DeveloperController::class, 'edit'],
    ['POST', '/developers/{id}/update',        DeveloperController::class, 'update'],
    ['POST', '/developers/{id}/delete',        DeveloperController::class, 'delete'],
];

/*Поиск совпадающего маршрута и вызов нужного метода контроллера.*/
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

foreach ($routes as [$method, $routePath, $controllerClass, $controllerMethod]) {
    if ($method !== $requestMethod) {
        continue;
    }

    $pattern = preg_replace_callback(
        '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
        static fn(array $matches): string => '(?P<' . $matches[1] . '>[0-9]+)',
        $routePath
    );

    if (preg_match('#^' . $pattern . '/?$#', $requestPath, $matches)) {
        $parameters = [];

        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $parameters[] = $value;
            }
        }

        $controller = new $controllerClass();
        $controller->{$controllerMethod}(...$parameters);
        exit;
    }
}

http_response_code(404);
echo 'Страница не найдена';
