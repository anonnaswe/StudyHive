<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/helpers/functions.php';
require_once __DIR__ . '/app/models/Database.php';
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Resource.php';
require_once __DIR__ . '/app/models/Comment.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/PageController.php';
require_once __DIR__ . '/app/controllers/ResourceController.php';

$page = $_GET['page'] ?? 'home';
try {
    switch ($page) {
        case 'home': (new PageController())->home(); break;
        case 'login': (new AuthController())->login(); break;
        case 'signup': (new AuthController())->signup(); break;
        case 'logout': (new AuthController())->logout(); break;
        case 'dashboard': (new PageController())->dashboard(); break;
        case 'profile': (new PageController())->profile(); break;
        case 'resources': (new ResourceController())->index(); break;
        case 'resources_create': (new ResourceController())->create(); break;
        case 'resources_store': (new ResourceController())->store(); break;
        case 'resources_delete': (new ResourceController())->delete(); break;
        case 'comment_store': (new ResourceController())->comment(); break;
        case 'admin_users': (new PageController())->adminUsers(); break;
        default: http_response_code(404); require __DIR__ . '/app/views/404.php';
    }
} catch (PDOException $e) {
    echo '<h2>Database Error</h2><p>Please create/import database first.</p><pre>' . e($e->getMessage()) . '</pre>';
}
