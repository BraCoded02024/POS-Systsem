<?php
// Routes for the application

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];

// Remove query string from URI if present
$requestUri = strtok($requestUri, '?');

// Remove base path from URI
$basePath = parse_url(BASE_URL, PHP_URL_PATH);
if ($basePath && strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Remove leading and trailing slashes
$requestUri = trim($requestUri, '/');

// Set default route if URI is empty
if (empty($requestUri)) {
    $requestUri = 'dashboard';
}

// Split URI into segments
$segments = explode('/', $requestUri);
$controller = isset($segments[0]) ? $segments[0] : 'dashboard';
$action = isset($segments[1]) ? $segments[1] : 'index';
$params = array_slice($segments, 2);

// Authentication check
$publicRoutes = [
    'auth/login',
    'auth/register',
    'auth/forgot_password',
    'auth/reset_password',
    'install/index'
];

$currentRoute = $controller . '/' . $action;

// Check if database is installed
if (!file_exists(__DIR__ . '/config/installed.php') && $currentRoute != 'install/index') {
    redirect(BASE_URL . '/install');
}

// Check if user is logged in for protected routes
if (!in_array($currentRoute, $publicRoutes) && !isLoggedIn()) {
    redirect(BASE_URL . '/auth/login');
}

// Define role-based access control
$adminRoutes = [
    'users',
    'settings',
    'reports'
];

$managerRoutes = [
    'products/create',
    'products/edit',
    'products/delete',
    'categories/create',
    'categories/edit',
    'categories/delete',
    'suppliers',
    'purchases'
];

// Check if user has permission to access the route
if (in_array($controller, $adminRoutes) && !hasRole('admin')) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    redirect(BASE_URL . '/dashboard');
}

if (in_array($currentRoute, $managerRoutes) && !hasRole(['admin', 'manager'])) {
    setFlashMessage('You do not have permission to access this page.', 'danger');
    redirect(BASE_URL . '/dashboard');
}

// Load the controller
$controllerFile = __DIR__ . '/controllers/' . $controller . '_controller.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Create controller class name
    $controllerClass = str_replace('_', '', ucwords($controller, '_')) . 'Controller';
    
    // Check if controller class exists
    if (class_exists($controllerClass)) {
        // Create controller instance
        $controllerInstance = new $controllerClass();
        
        // Check if action method exists
        if (method_exists($controllerInstance, $action)) {
            // Call action method with parameters
            call_user_func_array([$controllerInstance, $action], $params);
        } else {
            // Action not found
            require_once __DIR__ . '/views/errors/404.php';
        }
    } else {
        // Controller class not found
        require_once __DIR__ . '/views/errors/404.php';
    }
} else {
    // Controller file not found
    require_once __DIR__ . '/views/errors/404.php';
}
?>