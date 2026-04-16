<?php

session_start();

// Підключення автозавантажувача Composer
require_once 'vendor/autoload.php';

// Підключення контролерів
require_once 'Controllers/HomeController.php';
require_once 'Controllers/LoginController.php';
require_once 'Controllers/RegisterController.php';
require_once 'Controllers/GuestbookController.php';

/// Отримуємо URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', trim($uri, '/'));

// Видаляємо ім'я проекту з початку масиву
// (щоб роутинг працював у підпапці htdocs)
$projectFolder = 'BackEnd_Practice2_Trofymova';
if (isset($uri[0]) && $uri[0] === $projectFolder) {
    array_shift($uri);  // видаляє перший елемент
}

// Простий роутер
$controllerName = 'HomeController';

// Тепер перевіряємо $uri[0] (бо ми видалили назву проекту)
if (isset($uri[0]) && !empty($uri[0])) {
    switch ($uri[0]) {
        case 'guestbook':
            $controllerName = 'GuestbookController';
            break;
        case 'login':
            $controllerName = 'LoginController';
            break;
        case 'register':
            $controllerName = 'RegisterController';
            break;
        case 'admin':
            require_once 'admin.php';
            exit;
        case 'logout':
            require_once 'logout.php';
            exit;
        case '':
            $controllerName = 'HomeController';
            break;
        default:
            $controllerName = 'HomeController';
            break;
    }
}

// Створюємо та виконуємо контролер
$controllerClassName = 'guestbook\\Controllers\\' . $controllerName;

if (class_exists($controllerClassName)) {
    $controller = new $controllerClassName();
    $controller->execute();
} else {
    http_response_code(404);
    echo "404 - Сторінку не знайдено";
}