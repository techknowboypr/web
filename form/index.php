<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simple routing
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Remove base path if running in subdirectory
$basePath = dirname($_SERVER['SCRIPT_NAME']);
if ($basePath !== '/') {
    $path = substr($path, strlen($basePath));
}

// Route handling
switch ($path) {
    case '/':
        if (isLoggedIn()) {
            header('Location: /admin/dashboard');
        } else {
            header('Location: /admin/login');
        }
        break;
    
    case '/admin/login':
        require_once 'admin/login.php';
        break;
    
    case '/admin/logout':
        require_once 'admin/logout.php';
        break;
    
    case '/admin/dashboard':
        requireAuth();
        require_once 'admin/dashboard.php';
        break;
    
    case '/admin/forms':
        requireAuth();
        require_once 'admin/forms.php';
        break;
    
    case '/admin/forms/create':
        requireAuth();
        require_once 'admin/forms/create.php';
        break;
    
    case '/admin/forms/edit':
        requireAuth();
        require_once 'admin/forms/edit.php';
        break;
    
    case '/admin/forms/preview':
        requireAuth();
        require_once 'admin/forms/preview.php';
        break;
    
    case '/admin/links':
        requireAuth();
        require_once 'admin/links.php';
        break;
    
    case '/admin/responses':
        requireAuth();
        require_once 'admin/responses.php';
        break;
    
    case '/admin/customers':
        requireAuth();
        require_once 'admin/customers.php';
        break;
    
    case '/admin/notifications':
        requireAuth();
        require_once 'admin/notifications.php';
        break;
    
    default:
        // Check if it's a customer form link
        if (preg_match('/^\/form\/([a-zA-Z0-9-]+)$/', $path, $matches)) {
            $token = $matches[1];
            require_once 'customer/form.php';
        } else {
            http_response_code(404);
            require_once 'includes/404.php';
        }
        break;
}
?>