<?php
// Test export functionality
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'helpers/functions.php';

// Simulate admin login
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'admin';

require_once 'controllers/export_controller.php';

$exportController = new ExportController();

// Test export customers
echo "Testing export functionality...\n";

// Simulate POST request for customers export
$_POST['export_type'] = 'customers';
$_POST['date_from'] = '';
$_POST['date_to'] = '';

try {
    // Instead of calling index(), let's call the export method directly
    $exportController->exportCustomers('', '');

    echo "Export test completed!\n";
    echo "If you see this message, the export method executed successfully.\n";
    echo "The CSV file should have been generated and sent as a download.\n";
} catch (Exception $e) {
    echo "Export failed: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>