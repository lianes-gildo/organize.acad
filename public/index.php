<?php
session_start();

// Detect base directory (Local has public/ index, Web has root index)
$basePath = file_exists(__DIR__ . '/app') ? __DIR__ : dirname(__DIR__);

require_once $basePath . '/app/Core/Router.php';
require_once $basePath . '/app/Core/Controller.php';
require_once $basePath . '/app/Core/Database.php';

// Simple PSR-4ish Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = (file_exists(__DIR__ . '/app') ? __DIR__ : dirname(__DIR__)) . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Core\Bootstrap;

// Initialize System (Roles, Master, Dirs)
Bootstrap::init();

$router = new Router();

// Routes
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/about', 'HomeController@about');
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('GET', '/register', 'AuthController@showRegister');
$router->add('POST', '/api/register', 'AuthController@register');
$router->add('POST', '/api/login', 'AuthController@login');
$router->add('GET', '/logout', 'AuthController@logout');

// Dashboard & Admin Routes
$router->add('GET', '/dashboard', 'AdminController@index', ['Admin', 'Master']);
$router->add('POST', '/api/admin/update-role', 'AdminController@updateRole', ['Admin', 'Master']);
$router->add('POST', '/api/admin/update-user', 'AdminController@updateUserInfo', ['Admin', 'Master']);
$router->add('POST', '/api/admin/update-plan', 'AdminController@updatePlan', ['Admin', 'Master']);
$router->add('POST', '/api/admin/suspend', 'AdminController@suspendUser', ['Admin', 'Master']);
$router->add('POST', '/api/admin/reactivate', 'AdminController@reactivateUser', ['Admin', 'Master']);
$router->add('POST', '/api/admin/delete-user', 'AdminController@deleteUser', ['Admin', 'Master']);
$router->add('POST', '/api/admin/remove-blacklist', 'AdminController@removeFromBlacklist', ['Admin', 'Master']);

// Schedules Routes
$router->add('GET', '/meus-horarios', 'ScheduleController@index', ['User', 'Admin', 'Master']);
$router->add('GET', '/create-schedule', 'ScheduleController@createView', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/store-schedule', 'ScheduleController@store', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/check-schedule-name', 'ScheduleController@checkName', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/lock-schedule', 'ScheduleController@lockSchedule', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/delete-schedule', 'ScheduleController@delete', ['User', 'Admin', 'Master']);

// Profile Routes
$router->add('GET', '/profile', 'UserController@profile', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/profile/update', 'UserController@update', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/profile/password', 'UserController@changePassword', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/profile/photo', 'UserController@updatePhoto', ['User', 'Admin', 'Master']);

// Notification Routes
$router->add('GET', '/notifications', 'NotificationController@history', ['User', 'Admin', 'Master']);
$router->add('GET', '/api/notifications', 'NotificationController@list', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/notifications/send', 'NotificationController@send', ['Admin', 'Master']);
$router->add('POST', '/api/notifications/read', 'NotificationController@markRead', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/notifications/read-all', 'NotificationController@markAllRead', ['User', 'Admin', 'Master']);

// System & Real-time Routes
$router->add('GET', '/api/system/state-sync', 'SystemController@stateSync', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/system/heartbeat', 'SystemController@heartbeat', ['User', 'Admin', 'Master']);
$router->add('POST', '/api/system/beacon-logout', 'SystemController@beaconLogout');
$router->add('GET', '/api/system/user-status', 'SystemController@userStatus', ['Admin', 'Master']);

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Auto-detect script name for shared hosting
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/') {
    $uri = preg_replace('#^' . preg_quote($scriptName, '#') . '#', '', $uri);
}
if ($uri === '' || $uri === false) $uri = '/';

$router->dispatch($method, $uri);
