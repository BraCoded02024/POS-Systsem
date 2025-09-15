<?php
// Export controller

require_once __DIR__ . '/base_controller.php';

class ExportController extends BaseController
{
    /**
     * Index action - display export options
     */
    public function index()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to export data.', 'danger');
            $this->redirect(BASE_URL . '/settings');
        }

        // Check if form is submitted
        if ($this->isPost()) {
            $exportType = $this->getPost('export_type');
            $dateFrom = $this->getPost('date_from');
            $dateTo = $this->getPost('date_to');

            // Validate dates if provided
            if (!empty($dateFrom) && !empty($dateTo)) {
                if (strtotime($dateFrom) > strtotime($dateTo)) {
                    $this->setFlashMessage('From date cannot be later than To date.', 'danger');
                    $this->redirect(BASE_URL . '/export');
                }
            }

            switch ($exportType) {
                case 'customers':
                    $this->exportCustomers($dateFrom, $dateTo);
                    break;
                case 'products':
                    $this->exportProducts($dateFrom, $dateTo);
                    break;
                case 'sales':
                    $this->exportSales($dateFrom, $dateTo);
                    break;
                case 'purchases':
                    $this->exportPurchases($dateFrom, $dateTo);
                    break;
                case 'expenses':
                    $this->exportExpenses($dateFrom, $dateTo);
                    break;
                case 'suppliers':
                    $this->exportSuppliers($dateFrom, $dateTo);
                    break;
                case 'all':
                    $this->exportAllData($dateFrom, $dateTo);
                    break;
                default:
                    $this->setFlashMessage('Invalid export type selected.', 'danger');
                    $this->redirect(BASE_URL . '/export');
            }
        } else {
            // Render export view
            $this->render('settings/export');
        }
    }

    /**
     * Export customers data
     */
    private function exportCustomers($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT * FROM customers WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'customers_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'name', 'email', 'phone', 'address', 'created_at', 'updated_at']);
    }

    /**
     * Export products data
     */
    private function exportProducts($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND p.created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY p.name ASC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'products_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'name', 'description', 'category_name', 'price', 'cost_price', 'quantity', 'min_quantity', 'barcode', 'created_at', 'updated_at']);
    }

    /**
     * Export sales data
     */
    private function exportSales($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT s.*, c.name as customer_name, u.full_name as user_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id LEFT JOIN users u ON s.user_id = u.id WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND s.created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'sales_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'invoice_number', 'customer_name', 'user_name', 'total_amount', 'discount', 'tax', 'grand_total', 'payment_method', 'status', 'created_at']);
    }

    /**
     * Export purchases data
     */
    private function exportPurchases($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT p.*, s.name as supplier_name, u.full_name as user_name FROM purchases p LEFT JOIN suppliers s ON p.supplier_id = s.id LEFT JOIN users u ON p.user_id = u.id WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND p.created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'purchases_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'invoice_number', 'supplier_name', 'user_name', 'total_amount', 'discount', 'tax', 'grand_total', 'payment_method', 'status', 'created_at']);
    }

    /**
     * Export expenses data
     */
    private function exportExpenses($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT e.*, ec.name as category_name, u.full_name as user_name FROM expenses e LEFT JOIN expense_categories ec ON e.category_id = ec.id LEFT JOIN users u ON e.user_id = u.id WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND e.created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY e.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'expenses_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'description', 'category_name', 'amount', 'user_name', 'created_at']);
    }

    /**
     * Export suppliers data
     */
    private function exportSuppliers($dateFrom = null, $dateTo = null)
    {
        $sql = "SELECT * FROM suppliers WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= " AND created_at BETWEEN ? AND ?";
            $params[] = $dateFrom . ' 00:00:00';
            $params[] = $dateTo . ' 23:59:59';
            $types .= "ss";
        }

        $sql .= " ORDER BY name ASC";

        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $filename = 'suppliers_export_' . date('Y-m-d_H-i-s') . '.csv';
        $this->generateCSV($result, $filename, ['id', 'name', 'email', 'phone', 'address', 'created_at', 'updated_at']);
    }

    /**
     * Export all data as separate CSV files in a ZIP
     */
    private function exportAllData($dateFrom = null, $dateTo = null)
    {
        $zipFilename = 'all_data_export_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = sys_get_temp_dir() . '/' . $zipFilename;

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
            $this->setFlashMessage('Failed to create ZIP file.', 'danger');
            $this->redirect(BASE_URL . '/export');
        }

        // Export each data type
        $dataTypes = ['customers', 'products', 'sales', 'purchases', 'expenses', 'suppliers'];

        foreach ($dataTypes as $type) {
            $method = 'export' . ucfirst($type);
            if (method_exists($this, $method)) {
                // Get data
                $sql = $this->getExportSQL($type, $dateFrom, $dateTo);
                $stmt = $this->conn->prepare($sql['query']);
                if (!empty($sql['types'])) {
                    $stmt->bind_param($sql['types'], ...$sql['params']);
                }
                $stmt->execute();
                $result = $stmt->get_result();

                // Create CSV content
                $csvContent = $this->generateCSVContent($result, $sql['headers']);

                // Add to ZIP
                $zip->addFromString($type . '_export_' . date('Y-m-d_H-i-s') . '.csv', $csvContent);
            }
        }

        $zip->close();

        // Send ZIP file
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFilename . '"');
        header('Content-Length: ' . filesize($zipPath));
        readfile($zipPath);

        // Clean up
        unlink($zipPath);
        exit;
    }

    /**
     * Get export SQL for a data type
     */
    private function getExportSQL($type, $dateFrom = null, $dateTo = null)
    {
        $baseQueries = [
            'customers' => [
                'query' => "SELECT * FROM customers WHERE 1=1",
                'headers' => ['id', 'name', 'email', 'phone', 'address', 'created_at', 'updated_at'],
                'order' => "ORDER BY name ASC"
            ],
            'products' => [
                'query' => "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1",
                'headers' => ['id', 'name', 'description', 'category_name', 'price', 'cost_price', 'quantity', 'min_quantity', 'barcode', 'created_at', 'updated_at'],
                'order' => "ORDER BY p.name ASC"
            ],
            'sales' => [
                'query' => "SELECT s.*, c.name as customer_name, u.full_name as user_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id LEFT JOIN users u ON s.user_id = u.id WHERE 1=1",
                'headers' => ['id', 'invoice_number', 'customer_name', 'user_name', 'total_amount', 'discount', 'tax', 'grand_total', 'payment_method', 'status', 'created_at'],
                'order' => "ORDER BY s.created_at DESC"
            ],
            'purchases' => [
                'query' => "SELECT p.*, s.name as supplier_name, u.full_name as user_name FROM purchases p LEFT JOIN suppliers s ON p.supplier_id = s.id LEFT JOIN users u ON p.user_id = u.id WHERE 1=1",
                'headers' => ['id', 'invoice_number', 'supplier_name', 'user_name', 'total_amount', 'discount', 'tax', 'grand_total', 'payment_method', 'status', 'created_at'],
                'order' => "ORDER BY p.created_at DESC"
            ],
            'expenses' => [
                'query' => "SELECT e.*, ec.name as category_name, u.full_name as user_name FROM expenses e LEFT JOIN expense_categories ec ON e.category_id = ec.id LEFT JOIN users u ON e.user_id = u.id WHERE 1=1",
                'headers' => ['id', 'description', 'category_name', 'amount', 'user_name', 'created_at'],
                'order' => "ORDER BY e.created_at DESC"
            ],
            'suppliers' => [
                'query' => "SELECT * FROM suppliers WHERE 1=1",
                'headers' => ['id', 'name', 'email', 'phone', 'address', 'created_at', 'updated_at'],
                'order' => "ORDER BY name ASC"
            ]
        ];

        $query = $baseQueries[$type]['query'];
        $params = [];
        $types = "";

        if (!empty($dateFrom) && !empty($dateTo)) {
            $query .= " AND created_at BETWEEN ? AND ?";
            $params = [$dateFrom . ' 00:00:00', $dateTo . ' 23:59:59'];
            $types = "ss";
        }

        $query .= " " . $baseQueries[$type]['order'];

        return [
            'query' => $query,
            'params' => $params,
            'types' => $types,
            'headers' => $baseQueries[$type]['headers']
        ];
    }

    /**
     * Generate CSV file from database result
     */
    private function generateCSV($result, $filename, $headers)
    {
        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Create file pointer
        $output = fopen('php://output', 'w');

        // Write header row
        fputcsv($output, $headers);

        // Write data rows
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }

        // Close file pointer
        fclose($output);
        exit;
    }

    /**
     * Generate CSV content as string
     */
    private function generateCSVContent($result, $headers)
    {
        $output = fopen('php://temp', 'r+');

        // Write header row
        fputcsv($output, $headers);

        // Write data rows
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return $csvContent;
    }
}
?>