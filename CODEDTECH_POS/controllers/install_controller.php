<?php
// Install Controller

class InstallController {
    
    /**
     * Index action - installation page
     */
    public function index() {
        // Check if already installed
        if (file_exists(__DIR__ . '/../config/installed.php')) {
            redirect(BASE_URL . '/dashboard');
        }
        
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate database connection
            $dbHost = $_POST['db_host'] ?? 'localhost';
            $dbUser = $_POST['db_user'] ?? 'root';
            $dbPass = $_POST['db_pass'] ?? '';
            $dbName = $_POST['db_name'] ?? 'codedtech_pos';
            
            // Try to connect to database
            $conn = new mysqli($dbHost, $dbUser, $dbPass);
            
            // Check connection
            if ($conn->connect_error) {
                setFlashMessage('error', 'Database connection failed: ' . $conn->connect_error);
                redirect(BASE_URL . '/install');
            }
            
            // Update database config
            $configFile = __DIR__ . '/../config/database.php';
            $configContent = file_get_contents($configFile);
            
            // Replace database credentials
            $configContent = preg_replace("/define\('DB_HOST', '.*?'\);/", "define('DB_HOST', '$dbHost');", $configContent);
            $configContent = preg_replace("/define\('DB_USER', '.*?'\);/", "define('DB_USER', '$dbUser');", $configContent);
            $configContent = preg_replace("/define\('DB_PASS', '.*?'\);/", "define('DB_PASS', '$dbPass');", $configContent);
            $configContent = preg_replace("/define\('DB_NAME', '.*?'\);/", "define('DB_NAME', '$dbName');", $configContent);
            
            // Write updated config
            file_put_contents($configFile, $configContent);
            
            // Create database if not exists
            $sql = "CREATE DATABASE IF NOT EXISTS `$dbName`";
            if ($conn->query($sql) === FALSE) {
                setFlashMessage('error', 'Error creating database: ' . $conn->error);
                redirect(BASE_URL . '/install');
            }
            
            // Select database
            $conn->select_db($dbName);
            
            // Import schema
            $schemaFile = __DIR__ . '/../database/schema.sql';
            if (file_exists($schemaFile)) {
                $sql = file_get_contents($schemaFile);
                
                // Split SQL file into individual statements
                $statements = explode(';', $sql);
                
                // Execute each statement
                foreach ($statements as $statement) {
                    $statement = trim($statement);
                    if (!empty($statement)) {
                        if ($conn->query($statement) === FALSE) {
                            setFlashMessage('error', 'Error executing SQL: ' . $conn->error);
                            redirect(BASE_URL . '/install');
                        }
                    }
                }
            }
            
            // Create admin user
            $username = $_POST['admin_username'] ?? 'admin';
            $password = $_POST['admin_password'] ?? 'password';
            $email = $_POST['admin_email'] ?? 'admin@example.com';
            $fullName = $_POST['admin_name'] ?? 'Administrator';
            
            // Check if username is different from default
            $isCustomUsername = ($username !== 'admin');
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Check if admin user already exists
            $checkSql = "SELECT * FROM `users` WHERE `username` = '$username'";
            $result = $conn->query($checkSql);
            
            if ($result->num_rows == 0) {
                // Insert admin user if it doesn't exist
                $sql = "INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `status`) 
                        VALUES ('$username', '$hashedPassword', '$email', '$fullName', 'admin', 'active')";
                
                if ($conn->query($sql) === FALSE) {
                    setFlashMessage('error', 'Error creating admin user: ' . $conn->error);
                    redirect(BASE_URL . '/install');
                }
            } else {
                // Update existing admin user with new credentials
                $sql = "UPDATE `users` SET `password` = '$hashedPassword', `email` = '$email', `full_name` = '$fullName' 
                        WHERE `username` = '$username'";
                
                if ($conn->query($sql) === FALSE) {
                    setFlashMessage('error', 'Error updating admin user: ' . $conn->error);
                    redirect(BASE_URL . '/install');
                } else {
                    // Add a note that we updated the existing admin user
                    if ($isCustomUsername) {
                        setFlashMessage('info', "Updated existing user '$username' with new credentials.");
                    } else {
                        setFlashMessage('info', 'Updated default admin user with new credentials.');
                    }
                }
            }
            
            // Create installed file
            $installedFile = __DIR__ . '/../config/installed.php';
            $installedContent = "<?php\n// This file indicates that the system has been installed\ndefine('INSTALLED', true);\ndefine('INSTALLATION_DATE', '" . date('Y-m-d H:i:s') . "');\n?>";
            
            file_put_contents($installedFile, $installedContent);
            
            // Close connection
            $conn->close();
            
            // Redirect to login with appropriate message
            if ($result->num_rows == 0) {
                setFlashMessage('success', 'Installation completed successfully! You can now login with your new admin credentials.');
            } else {
                setFlashMessage('success', 'Installation completed successfully! You can now login with your updated admin credentials.');
            }
            redirect(BASE_URL . '/auth/login');
        }
        
        // Load view
        include_once __DIR__ . '/../views/install/index.php';
    }
}
?>