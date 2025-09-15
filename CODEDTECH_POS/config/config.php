<?php
// Application configuration

// Application name
define('APP_NAME', 'CODEDTECH POS');

// Base URL - update this according to your server configuration
define('BASE_URL', 'http://localhost/CODEDTECH_POS');

// Default timezone
date_default_timezone_set('UTC');

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session configuration is now in index.php

// Default currency symbol
define('CURRENCY_SYMBOL', '$');

// Default date format
define('DATE_FORMAT', 'd-m-Y');

// Default time format
define('TIME_FORMAT', 'h:i A');

// Default datetime format
define('DATETIME_FORMAT', 'd-m-Y h:i A');

// Default pagination limit
define('PAGINATION_LIMIT', 10);

// Upload directory
define('UPLOAD_DIR', 'uploads/');

// Maximum upload size (in bytes) - 5MB
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

// Allowed file types for upload
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Version
define('APP_VERSION', '1.0.0');
?>