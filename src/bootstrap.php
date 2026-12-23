<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// Автозагрузка классов из папки src
spl_autoload_register(static function (string $class): void {
    require __DIR__ . '/' . $class . '.php';
});
require __DIR__ . '/helpers.php';

Database::init(require __DIR__ . '/../config.php');

// Защита от CSRF: каждый POST-запрос должен содержать токен из сессии
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !hash_equals(csrf_token(), input('csrf'))) {
    http_response_code(403);
    exit('Сессия устарела. Вернитесь назад и обновите страницу.');
}
