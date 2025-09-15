<?php
// Settings controller

require_once __DIR__ . '/base_controller.php';

class SettingsController extends BaseController
{
    /**
     * Index action - display and update settings
     */
    public function index()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to manage settings.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get all settings
        $sql = "SELECT * FROM settings ORDER BY setting_key ASC";
        $result = $this->conn->query($sql);

        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $formData = $this->getPost();

            // Start transaction
            $this->conn->begin_transaction();

            try {
                // Update settings
                foreach ($formData as $name => $value) {
                    // Skip CSRF token and other non-setting fields
                    if ($name === 'csrf_token' || $name === 'submit') {
                        continue;
                    }

                    // Check if setting exists
                    $sql = "SELECT * FROM settings WHERE setting_key = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("s", $name);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        // Update existing setting
                        $sql = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("ss", $value, $name);
                        $stmt->execute();
                    } else {
                        // Insert new setting
                        $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("ss", $name, $value);
                        $stmt->execute();
                    }

                    // Update settings array
                    $settings[$name] = $value;
                }

                // Commit transaction
                $this->conn->commit();

                // Settings updated successfully
                $this->setFlashMessage('Settings updated successfully.', 'success');
                $this->redirect(BASE_URL . '/settings');
            } catch (Exception $e) {
                // Rollback transaction
                $this->conn->rollback();

                // Settings update failed
                $this->setFlashMessage('Settings update failed: ' . $e->getMessage(), 'danger');
            }
        }

        // Set view data
        $this->set('settings', $settings);

        // Render settings view
        $this->render('settings/index');
    }

    /**
     * Company action - display and update company settings
     */
    public function company()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to manage company settings.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get company settings
        $companySettings = [
            'company_name' => getSetting('company_name', APP_NAME),
            'company_address' => getSetting('company_address', ''),
            'company_phone' => getSetting('company_phone', ''),
            'company_email' => getSetting('company_email', ''),
            'company_website' => getSetting('company_website', ''),
            'company_tax_number' => getSetting('company_tax_number', ''),
            'company_registration_number' => getSetting('company_registration_number', ''),
            'invoice_footer' => getSetting('invoice_footer', 'Thank you for your business!'),
            'receipt_footer' => getSetting('receipt_footer', 'Thank you for your purchase!')
        ];

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $companyName = $this->getPost('company_name');
            $companyAddress = $this->getPost('company_address');
            $companyPhone = $this->getPost('company_phone');
            $companyEmail = $this->getPost('company_email');
            $companyWebsite = $this->getPost('company_website');
            $companyTaxNumber = $this->getPost('company_tax_number');
            $companyRegistrationNumber = $this->getPost('company_registration_number');
            $invoiceFooter = $this->getPost('invoice_footer');
            $receiptFooter = $this->getPost('receipt_footer');

            // Validate form data
            $errors = [];

            if (empty($companyName)) {
                $errors['company_name'] = 'Company name is required';
            }

            if (!empty($companyEmail) && !filter_var($companyEmail, FILTER_VALIDATE_EMAIL)) {
                $errors['company_email'] = 'Invalid email format';
            }

            if (!empty($companyWebsite) && !filter_var($companyWebsite, FILTER_VALIDATE_URL)) {
                $errors['company_website'] = 'Invalid website URL format';
            }

            if (empty($errors)) {
                // Start transaction
                $this->conn->begin_transaction();

                try {
                    // Update settings
                    $settings = [
                        'company_name' => $companyName,
                        'company_address' => $companyAddress,
                        'company_phone' => $companyPhone,
                        'company_email' => $companyEmail,
                        'company_website' => $companyWebsite,
                        'company_tax_number' => $companyTaxNumber,
                        'company_registration_number' => $companyRegistrationNumber,
                        'invoice_footer' => $invoiceFooter,
                        'receipt_footer' => $receiptFooter
                    ];

                    foreach ($settings as $name => $value) {
                        // Check if setting exists
                        $sql = "SELECT * FROM settings WHERE setting_key = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("s", $name);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            // Update existing setting
                            $sql = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ss", $value, $name);
                            $stmt->execute();
                        } else {
                            // Insert new setting
                            $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ss", $name, $value);
                            $stmt->execute();
                        }

                        // Update company settings array
                        $companySettings[$name] = $value;
                    }

                    // Commit transaction
                    $this->conn->commit();

                    // Settings updated successfully
                    $this->setFlashMessage('Company settings updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/settings/company');
                } catch (Exception $e) {
                    // Rollback transaction
                    $this->conn->rollback();

                    // Settings update failed
                    $this->setFlashMessage('Company settings update failed: ' . $e->getMessage(), 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('company_settings', $companySettings);
        } else {
            // Set view data
            $this->set('company_settings', $companySettings);
        }

        // Render company settings view
        $this->render('settings/company');
    }

    /**
     * System action - display and update system settings
     */
    public function system()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to manage system settings.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get system settings
        $systemSettings = [
            'default_tax' => getSetting('default_tax', 0),
            'default_discount' => getSetting('default_discount', 0),
            'currency_symbol' => getSetting('currency_symbol', CURRENCY_SYMBOL),
            'date_format' => getSetting('date_format', DATE_FORMAT),
            'time_format' => getSetting('time_format', TIME_FORMAT),
            'pagination_limit' => getSetting('pagination_limit', PAGINATION_LIMIT),
            'low_stock_threshold' => getSetting('low_stock_threshold', 10),
            'enable_registration' => getSetting('enable_registration', 0),
            'default_role' => getSetting('default_role', 'cashier')
        ];

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $defaultTax = $this->getPost('default_tax');
            $defaultDiscount = $this->getPost('default_discount');
            $currencySymbol = $this->getPost('currency_symbol');
            $dateFormat = $this->getPost('date_format');
            $timeFormat = $this->getPost('time_format');
            $paginationLimit = $this->getPost('pagination_limit');
            $lowStockThreshold = $this->getPost('low_stock_threshold');
            $enableRegistration = $this->getPost('enable_registration') ? 1 : 0;
            $defaultRole = $this->getPost('default_role');

            // Validate form data
            $errors = [];

            if (!is_numeric($defaultTax) || $defaultTax < 0) {
                $errors['default_tax'] = 'Default tax must be a non-negative number';
            }

            if (!is_numeric($defaultDiscount) || $defaultDiscount < 0) {
                $errors['default_discount'] = 'Default discount must be a non-negative number';
            }

            if (empty($currencySymbol)) {
                $errors['currency_symbol'] = 'Currency symbol is required';
            }

            if (empty($dateFormat)) {
                $errors['date_format'] = 'Date format is required';
            }

            if (empty($timeFormat)) {
                $errors['time_format'] = 'Time format is required';
            }

            if (!is_numeric($paginationLimit) || $paginationLimit < 1) {
                $errors['pagination_limit'] = 'Pagination limit must be a positive number';
            }

            if (!is_numeric($lowStockThreshold) || $lowStockThreshold < 0) {
                $errors['low_stock_threshold'] = 'Low stock threshold must be a non-negative number';
            }

            if (!in_array($defaultRole, ['admin', 'manager', 'cashier'])) {
                $errors['default_role'] = 'Invalid default role';
            }

            if (empty($errors)) {
                // Start transaction
                $this->conn->begin_transaction();

                try {
                    // Update settings
                    $settings = [
                        'default_tax' => $defaultTax,
                        'default_discount' => $defaultDiscount,
                        'currency_symbol' => $currencySymbol,
                        'date_format' => $dateFormat,
                        'time_format' => $timeFormat,
                        'pagination_limit' => $paginationLimit,
                        'low_stock_threshold' => $lowStockThreshold,
                        'enable_registration' => $enableRegistration,
                        'default_role' => $defaultRole
                    ];

                    foreach ($settings as $name => $value) {
                        // Check if setting exists
                        $sql = "SELECT * FROM settings WHERE setting_key = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("s", $name);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            // Update existing setting
                            $sql = "UPDATE settings SET setting_value = ? WHERE setting_key = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ss", $value, $name);
                            $stmt->execute();
                        } else {
                            // Insert new setting
                            $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ss", $name, $value);
                            $stmt->execute();
                        }

                        // Update system settings array
                        $systemSettings[$name] = $value;
                    }

                    // Commit transaction
                    $this->conn->commit();

                    // Settings updated successfully
                    $this->setFlashMessage('System settings updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/settings/system');
                } catch (Exception $e) {
                    // Rollback transaction
                    $this->conn->rollback();

                    // Settings update failed
                    $this->setFlashMessage('System settings update failed: ' . $e->getMessage(), 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('system_settings', $systemSettings);
        } else {
            // Set view data
            $this->set('system_settings', $systemSettings);
        }

        // Render system settings view
        $this->render('settings/system');
    }

    /**
     * Backup action - backup database
     */
    public function backup()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to backup database.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Set backup filename
        $backupFile = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
        $backupPath = __DIR__ . '/../backups/' . $backupFile;

        // Create backups directory if it doesn't exist
        if (!file_exists(__DIR__ . '/../backups')) {
            mkdir(__DIR__ . '/../backups', 0755, true);
        }

        // Get all tables
        $tables = [];
        $result = $this->conn->query('SHOW TABLES');
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        // Start output buffering
        ob_start();

        // Add drop table statements
        echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            echo "DROP TABLE IF EXISTS `$table`;\n";
        }

        echo "\nSET FOREIGN_KEY_CHECKS = 1;\n\n";

        // Add create table statements and data
        foreach ($tables as $table) {
            // Get create table statement
            $result = $this->conn->query("SHOW CREATE TABLE `$table`");
            $row = $result->fetch_row();
            echo $row[1] . ";\n\n";

            // Get table data
            $result = $this->conn->query("SELECT * FROM `$table`");
            $numFields = $result->field_count;
            $numRows = $result->num_rows;

            if ($numRows > 0) {
                // Get field names
                $fields = [];
                $fieldInfo = $result->fetch_fields();
                foreach ($fieldInfo as $field) {
                    $fields[] = "`" . $field->name . "`";
                }

                // Start insert statement
                echo "INSERT INTO `$table` (" . implode(", ", $fields) . ") VALUES\n";

                // Add data
                $rowCount = 0;
                while ($row = $result->fetch_row()) {
                    $rowCount++;

                    echo "(";
                    for ($i = 0; $i < $numFields; $i++) {
                        if (is_null($row[$i])) {
                            echo "NULL";
                        } else {
                            echo "'" . $this->conn->real_escape_string($row[$i]) . "'";
                        }

                        if ($i < $numFields - 1) {
                            echo ", ";
                        }
                    }

                    if ($rowCount < $numRows) {
                        echo "),\n";
                    } else {
                        echo ");\n\n";
                    }
                }
            }
        }

        // Get output buffer
        $backup = ob_get_clean();

        // Write backup to file
        if (file_put_contents($backupPath, $backup) !== false) {
            // Backup created successfully
            $this->setFlashMessage('Database backup created successfully.', 'success');

            // Set headers for download
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $backupFile . '"');
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($backupPath));

            // Read file and output to browser
            readfile($backupPath);

            // Delete backup file
            unlink($backupPath);

            exit;
        } else {
            // Backup creation failed
            $this->setFlashMessage('Database backup creation failed. Please try again.', 'danger');
            $this->redirect(BASE_URL . '/settings');
        }
    }
}
?>