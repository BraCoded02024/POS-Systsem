<?php
// Database initialization script

// Include database configuration
require_once 'config/database.php';

// Get database connection
$conn = getDbConnection();

// Function to execute SQL file
function executeSQLFile($conn, $file) {
    $sql = file_get_contents($file);
    
    // Split SQL file into individual statements
    $statements = explode(';', $sql);
    
    // Execute each statement
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            if ($conn->query($statement) === FALSE) {
                echo "Error executing statement: " . $conn->error . "<br>";
                echo "Statement: " . $statement . "<br><br>";
            }
        }
    }
    
    return true;
}

// Execute schema.sql file
$schemaFile = __DIR__ . '/database/schema.sql';
if (file_exists($schemaFile)) {
    echo "<h2>Initializing database...</h2>";
    if (executeSQLFile($conn, $schemaFile)) {
        echo "<p>Database initialized successfully!</p>";
        
        // Create admin user
        $username = 'admin';
        $password = 'password';
        $email = 'admin@example.com';
        $fullName = 'Administrator';
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Check if admin user already exists
        $checkSql = "SELECT * FROM `users` WHERE `username` = '$username'";
        $result = $conn->query($checkSql);
        
        if ($result && $result->num_rows == 0) {
            // Insert admin user if it doesn't exist
            $sql = "INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`, `status`) 
                    VALUES ('$username', '$hashedPassword', '$email', '$fullName', 'admin', 'active')";
            
            if ($conn->query($sql) === FALSE) {
                echo "<p>Error creating admin user: " . $conn->error . "</p>";
            } else {
                echo "<p>Default admin credentials:</p>";
                echo "<ul>";
                echo "<li>Username: admin</li>";
                echo "<li>Password: password</li>";
                echo "</ul>";
            }
        } else {
            echo "<p>Admin user already exists.</p>";
        }
        
        echo "<p><a href='index.php'>Go to application</a></p>";
    } else {
        echo "<p>Error initializing database.</p>";
    }
} else {
    echo "<p>Schema file not found.</p>";
}

// Close connection
$conn->close();
?>