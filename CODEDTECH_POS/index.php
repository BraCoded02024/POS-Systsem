<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Main entry point for the application
session_start();

// Include configuration files
require_once 'config/config.php';
require_once 'config/database.php';

// Include helper functions
require_once 'helpers/functions.php';

// Route the request
require_once 'routes.php';
?>