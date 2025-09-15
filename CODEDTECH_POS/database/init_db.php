<?php
// Database initialization script

// Include database configuration
require_once '../config/database.php';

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
$schemaFile = __DIR__ . '/schema.sql';
if (file_exists($schemaFile)) {
    echo "<h2>Initializing database...</h2>";
    if (executeSQLFile($conn, $schemaFile)) {
        echo "<p>Database initialized successfully!</p>";
        echo "<p>Default admin credentials:</p>";
        echo "<ul>";
        echo "<li>Username: admin</li>";
        echo "<li>Password: password</li>";
        echo "</ul>";
        echo "<p><a href='../index.php'>Go to application</a></p>";
    } else {
        echo "<p>Error initializing database.</p>";
    }
} else {
    echo "<p>Schema file not found.</p>";
}

// Close connection
$conn->close();
?>