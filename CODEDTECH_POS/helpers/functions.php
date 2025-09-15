<?php
// Helper functions for the application

/**
 * Redirect to a specific URL
 *
 * @param string $url The URL to redirect to
 * @return void
 */
function redirect($url)
{
    header("Location: $url");
    exit;
}

/**
 * Display a flash message
 *
 * @param string $message The message to display
 * @param string $type The type of message (success, danger, warning, info)
 * @return void
 */
function setFlashMessage($message, $type = 'info')
{
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get and clear flash message
 *
 * @return array|null The flash message or null if none exists
 */
function getFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $flashMessage = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flashMessage;
    }
    return null;
}

/**
 * Check if user is logged in
 *
 * @return boolean True if user is logged in, false otherwise
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if user has a specific role
 *
 * @param string|array $roles The role(s) to check for
 * @return boolean True if user has the role, false otherwise
 */
function hasRole($roles)
{
    if (!isLoggedIn()) {
        return false;
    }

    if (!is_array($roles)) {
        $roles = [$roles];
    }

    return in_array($_SESSION['user_role'], $roles);
}

/**
 * Sanitize input data
 *
 * @param string $data The data to sanitize
 * @return string The sanitized data
 */
function sanitize($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Safely output HTML content with null handling
 *
 * @param mixed $value The value to output
 * @param string $default The default value if null/empty
 * @return string The safely escaped HTML content
 */
function safeHtml($value, $default = '')
{
    if ($value === null || $value === '') {
        return htmlspecialchars($default, ENT_QUOTES, 'UTF-8');
    }
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Safely format currency with null handling
 *
 * @param mixed $amount The amount to format
 * @return string The formatted currency string
 */
function safeFormatCurrency($amount)
{
    if ($amount === null || $amount === '') {
        return CURRENCY_SYMBOL . '0.00';
    }
    return formatCurrency($amount);
}

/**
 * Format currency
 *
 * @param float $amount The amount to format
 * @return string The formatted amount
 */
function formatCurrency($amount)
{
    return CURRENCY_SYMBOL . number_format($amount, 2);
}

/**
 * Format date
 *
 * @param string $date The date to format
 * @param string $format The format to use (default: DATE_FORMAT)
 * @return string The formatted date
 */
function formatDate($date, $format = null)
{
    if (empty($date)) {
        return '';
    }

    if ($format === null) {
        $format = DATE_FORMAT;
    }

    $dateObj = new DateTime($date);
    return $dateObj->format($format);
}

/**
 * Generate a random string
 *
 * @param int $length The length of the string
 * @return string The random string
 */
function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Generate a unique invoice number
 *
 * @return string The invoice number
 */
function generateInvoiceNumber()
{
    global $conn;

    // Get invoice prefix from settings
    $sql = "SELECT setting_value FROM settings WHERE setting_key = 'invoice_prefix'";
    $result = $conn->query($sql);
    $prefix = 'INV-';
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $prefix = $row['setting_value'];
    }

    // Generate invoice number
    $invoiceNumber = $prefix . date('Ymd') . '-' . generateRandomString(4);

    // Check if invoice number already exists
    $sql = "SELECT id FROM sales WHERE invoice_number = '$invoiceNumber'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        // If exists, generate a new one
        return generateInvoiceNumber();
    }

    return $invoiceNumber;
}

/**
 * Get setting value
 *
 * @param string $key The setting key
 * @param mixed $default The default value if setting not found
 * @return mixed The setting value or default if not found
 */
function getSetting($key, $default = null)
{
    global $conn;

    $sql = "SELECT setting_value FROM settings WHERE setting_key = '$key'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['setting_value'];
    }

    return $default;
}

/**
 * Update setting value
 *
 * @param string $key The setting key
 * @param mixed $value The setting value
 * @return boolean True if successful, false otherwise
 */
function updateSetting($key, $value)
{
    global $conn;

    $key = $conn->real_escape_string($key);
    $value = $conn->real_escape_string($value);

    $sql = "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value') 
            ON DUPLICATE KEY UPDATE setting_value = '$value'";

    return $conn->query($sql);
}

/**
 * Get user by ID
 *
 * @param int $userId The user ID
 * @return array|null The user data or null if not found
 */
function getUserById($userId)
{
    global $conn;

    $userId = (int) $userId;
    $sql = "SELECT id, username, email, full_name, role, status, last_login, created_at, updated_at 
            FROM users WHERE id = $userId";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    return null;
}

/**
 * Get current user
 *
 * @return array|null The current user data or null if not logged in
 */
function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }

    return getUserById($_SESSION['user_id']);
}

/**
 * Get current user ID
 *
 * @return int|null The current user ID or null if not logged in
 */
function getCurrentUserId()
{
    if (!isLoggedIn()) {
        return null;
    }

    return $_SESSION['user_id'];
}

/**
 * Check if a product is low in stock
 *
 * @param int $quantity The current quantity
 * @param int $reorderLevel The reorder level
 * @return boolean True if low in stock, false otherwise
 */
function isLowStock($quantity, $reorderLevel)
{
    return $quantity <= $reorderLevel;
}

/**
 * Calculate total sales for a period
 *
 * @param string $startDate The start date (Y-m-d)
 * @param string $endDate The end date (Y-m-d)
 * @return float The total sales amount
 */
function calculateTotalSales($startDate, $endDate)
{
    global $conn;

    $sql = "SELECT SUM(total_amount) as total FROM sales 
            WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }

    return 0;
}

/**
 * Calculate total expenses for a period
 *
 * @param string $startDate The start date (Y-m-d)
 * @param string $endDate The end date (Y-m-d)
 * @return float The total expenses amount
 */
function calculateTotalExpenses($startDate, $endDate)
{
    global $conn;

    $sql = "SELECT SUM(amount) as total FROM expenses
            WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }

    return 0;
}

/**
 * Calculate profit for a period
 *
 * @param string $startDate The start date (Y-m-d)
 * @param string $endDate The end date (Y-m-d)
 * @return float The profit amount
 */
function calculateProfit($startDate, $endDate)
{
    $totalSales = calculateTotalSales($startDate, $endDate);
    $totalExpenses = calculateTotalExpenses($startDate, $endDate);

    return $totalSales - $totalExpenses;
}

/**
 * Get top selling products
 *
 * @param int $limit The number of products to return
 * @return array The top selling products
 */
function getTopSellingProducts($limit = 5)
{
    global $conn;

    $sql = "SELECT p.id, p.name, c.name as category, SUM(si.quantity) as quantity, SUM(si.subtotal) as revenue
            FROM products p
            JOIN sale_items si ON p.id = si.product_id
            JOIN sales s ON si.sale_id = s.id
            LEFT JOIN categories c ON p.category_id = c.id
            GROUP BY p.id
            ORDER BY quantity DESC
            LIMIT $limit";
    $result = $conn->query($sql);

    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }

    return $products;
}

/**
 * Get recent sales
 *
 * @param int $limit The number of sales to return
 * @return array The recent sales
 */
function getRecentSales($limit = 5)
{
    global $conn;

    $sql = "SELECT s.id, s.invoice_number, s.total_amount, s.created_at, c.name as customer_name 
            FROM sales s 
            LEFT JOIN customers c ON s.customer_id = c.id 
            ORDER BY s.created_at DESC 
            LIMIT $limit";
    $result = $conn->query($sql);

    $sales = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sales[] = $row;
        }
    }

    return $sales;
}

/**
 * Get products that need to be restocked
 *
 * @return array The products that need to be restocked
 */
function getProductsToRestock()
{
    global $conn;

    $sql = "SELECT id, name, quantity, reorder_level 
            FROM products 
            WHERE quantity <= reorder_level AND status = 'active'";
    $result = $conn->query($sql);

    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }

    return $products;
}

/**
 * Get pagination HTML
 *
 * @param int $totalItems Total number of items
 * @param int $currentPage Current page number
 * @param int $itemsPerPage Number of items per page
 * @param string $url Base URL for pagination links
 * @return string The pagination HTML
 */
function getPagination($totalItems, $currentPage, $itemsPerPage, $url)
{
    $totalPages = ceil($totalItems / $itemsPerPage);

    if ($totalPages <= 1) {
        return '';
    }

    // Make sure URL starts with /CODEDTECH_POS/ if it doesn't already
    if (strpos($url, '/CODEDTECH_POS/') !== 0 && strpos($url, 'http') !== 0) {
        $url = '/CODEDTECH_POS' . $url;
    }

    $html = '<nav aria-label="Page navigation"><ul class="pagination">';

    // Previous button
    if ($currentPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($currentPage - 1) . '">&laquo; Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><a class="page-link" href="#">&laquo; Previous</a></li>';
    }

    // Page numbers
    $startPage = max(1, $currentPage - 2);
    $endPage = min($totalPages, $currentPage + 2);

    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }

    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($currentPage + 1) . '">Next &raquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><a class="page-link" href="#">Next &raquo;</a></li>';
    }

    $html .= '</ul></nav>';

    return $html;
}
?>