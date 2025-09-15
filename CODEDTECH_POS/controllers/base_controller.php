<?php
// Base controller class

class BaseController
{
    protected $conn;
    protected $viewData = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Set view data
     *
     * @param string $key The data key
     * @param mixed $value The data value
     * @return void
     */
    protected function set($key, $value)
    {
        $this->viewData[$key] = $value;
    }

    /**
     * Render a view
     *
     * @param string $view The view to render
     * @param array $data Additional data to pass to the view
     * @return void
     */
    protected function render($view, $data = [])
    {
        // Merge view data with additional data
        $data = array_merge($this->viewData, $data);

        // Extract data to variables
        extract($data);

        // Debug: Log the view path
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        error_log("DEBUG: Attempting to render view: " . $view);
        error_log("DEBUG: Full view path: " . $viewPath);
        error_log("DEBUG: File exists: " . (file_exists($viewPath) ? 'YES' : 'NO'));

        // Include header
        require_once __DIR__ . '/../views/layouts/header.php';

        // Include view
        require_once $viewPath;

        // Include footer
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Render a view without layout
     *
     * @param string $view The view to render
     * @param array $data Additional data to pass to the view
     * @return void
     */
    protected function renderPartial($view, $data = [])
    {
        // Merge view data with additional data
        $data = array_merge($this->viewData, $data);

        // Extract data to variables
        extract($data);

        // Include view
        require_once __DIR__ . '/../views/' . $view . '.php';
    }

    /**
     * Render JSON response
     *
     * @param mixed $data The data to encode as JSON
     * @param int $statusCode The HTTP status code
     * @return void
     */
    protected function renderJson($data, $statusCode = 200)
    {
        // Set content type header
        header('Content-Type: application/json');

        // Set status code
        http_response_code($statusCode);

        // Output JSON data
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect to a URL
     *
     * @param string $url The URL to redirect to
     * @return void
     */
    protected function redirect($url)
    {
        redirect($url);
    }

    /**
     * Set flash message
     *
     * @param string $message The message to display
     * @param string $type The type of message (success, danger, warning, info)
     * @return void
     */
    protected function setFlashMessage($message, $type = 'info')
    {
        setFlashMessage($message, $type);
    }

    /**
     * Get POST data
     *
     * @param string $key The key to get
     * @param mixed $default The default value if key not found
     * @return mixed The POST data value or default if not found
     */
    protected function getPost($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }

    /**
     * Get GET data
     *
     * @param string $key The key to get
     * @param mixed $default The default value if key not found
     * @return mixed The GET data value or default if not found
     */
    protected function getQuery($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    /**
     * Check if request is POST
     *
     * @return boolean True if request is POST, false otherwise
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Check if request is AJAX
     *
     * @return boolean True if request is AJAX, false otherwise
     */
    protected function isAjax()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Validate required fields
     *
     * @param array $fields The fields to validate
     * @param array $data The data to validate
     * @return array The validation errors
     */
    protected function validateRequired($fields, $data)
    {
        $errors = [];

        foreach ($fields as $field) {
            if (!isset($data[$field]) || trim($data[$field]) === '') {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            }
        }

        return $errors;
    }

    /**
     * Validate email
     *
     * @param string $email The email to validate
     * @return boolean True if email is valid, false otherwise
     */
    protected function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Sanitize data
     *
     * @param array $data The data to sanitize
     * @return array The sanitized data
     */
    protected function sanitizeData($data)
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $sanitized[$key] = sanitize($value);
        }

        return $sanitized;
    }
}
?>