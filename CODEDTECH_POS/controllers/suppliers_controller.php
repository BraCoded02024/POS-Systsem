<?php
// Suppliers controller

require_once __DIR__ . '/base_controller.php';

class SuppliersController extends BaseController {
    /**
     * Index action - list all suppliers
     */
    public function index() {
        // Get current page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        
        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;
        
        // Build query
        $sql = "SELECT * FROM suppliers WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM suppliers WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $countSql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "ssss";
        }
        
        // Add order by
        $sql .= " ORDER BY name ASC";
        
        // Prepare and execute count query
        $countParams = $params; // Create a copy of params for count query
        $countTypes = $types;   // Create a copy of types for count query
        
        $stmt = $this->conn->prepare($countSql);
        if (!empty($countTypes)) {
            $stmt->bind_param($countTypes, ...$countParams);
        }
        $stmt->execute();
        $countResult = $stmt->get_result();
        $totalItems = $countResult->fetch_assoc()['total'];
        
        // Add limit for main query
        $sql .= " LIMIT ?, ?";
        $params[] = $offset;
        $params[] = $limit;
        $types .= "ii";
        
        // Prepare and execute main query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Fetch suppliers
        $suppliers = [];
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
        
        // Set view data
        $this->set('suppliers', $suppliers);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        
        // Render suppliers index view
        $this->render('suppliers/index');
    }
    
    /**
     * View action - view a single supplier
     */
    public function view($id = null) {
        if (!$id) {
            $this->setFlashMessage('Supplier ID is required.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Get supplier
        $sql = "SELECT * FROM suppliers WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Supplier not found.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        $supplier = $result->fetch_assoc();
        
        // Get supplier's purchases
        $sql = "SELECT p.*, u.full_name as user_name 
                FROM purchases p 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.supplier_id = ? 
                ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $purchases = [];
        while ($row = $result->fetch_assoc()) {
            $purchases[] = $row;
        }
        
        // Set view data
        $this->set('supplier', $supplier);
        $this->set('purchases', $purchases);
        
        // Render supplier view
        $this->render('suppliers/view');
    }
    
    /**
     * Create action - create a new supplier
     */
    public function create() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to create suppliers.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $email = $this->getPost('email');
            $phone = $this->getPost('phone');
            $address = $this->getPost('address');
            
            // Validate form data
            $errors = $this->validateRequired(['name', 'phone'], $_POST);
            
            // Validate email if provided
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            }
            
            // Check if email already exists
            if (!empty($email)) {
                $sql = "SELECT id FROM suppliers WHERE email = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }
            
            // Check if phone already exists
            $sql = "SELECT id FROM suppliers WHERE phone = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $phone);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['phone'] = 'Phone number already exists';
            }
            
            if (empty($errors)) {
                // Insert supplier into database
                $sql = "INSERT INTO suppliers (name, email, phone, address) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssss", $name, $email, $phone, $address);
                
                if ($stmt->execute()) {
                    // Supplier created successfully
                    $this->setFlashMessage('Supplier created successfully.', 'success');
                    
                    // Check if redirect parameter is set
                    if (isset($_GET['redirect']) && $_GET['redirect'] === 'purchases/create') {
                        $this->redirect(BASE_URL . '/purchases/create');
                    } else {
                        $this->redirect(BASE_URL . '/suppliers');
                    }
                } else {
                    // Supplier creation failed
                    $this->setFlashMessage('Supplier creation failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address
            ]);
        }
        
        // Render supplier create view
        $this->render('suppliers/create');
    }
    
    /**
     * Edit action - edit an existing supplier
     */
    public function edit($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit suppliers.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        if (!$id) {
            $this->setFlashMessage('Supplier ID is required.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Get supplier
        $sql = "SELECT * FROM suppliers WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Supplier not found.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        $supplier = $result->fetch_assoc();
        
        // Set view data
        $this->set('supplier', $supplier);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $email = $this->getPost('email');
            $phone = $this->getPost('phone');
            $address = $this->getPost('address');
            
            // Validate form data
            $errors = $this->validateRequired(['name', 'phone'], $_POST);
            
            // Validate email if provided
            if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            }
            
            // Check if email already exists (for another supplier)
            if (!empty($email) && $email !== $supplier['email']) {
                $sql = "SELECT id FROM suppliers WHERE email = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $email, $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }
            
            // Check if phone already exists (for another supplier)
            if ($phone !== $supplier['phone']) {
                $sql = "SELECT id FROM suppliers WHERE phone = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $phone, $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['phone'] = 'Phone number already exists';
                }
            }
            
            if (empty($errors)) {
                // Update supplier in database
                $sql = "UPDATE suppliers SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
                
                if ($stmt->execute()) {
                    // Supplier updated successfully
                    $this->setFlashMessage('Supplier updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/suppliers');
                } else {
                    // Supplier update failed
                    $this->setFlashMessage('Supplier update failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address
            ]);
        } else {
            // Pre-fill form with supplier data
            $this->set('form_data', $supplier);
        }
        
        // Render supplier edit view
        $this->render('suppliers/edit');
    }
    
    /**
     * Delete action - delete a supplier
     */
    public function delete($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete suppliers.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        if (!$id) {
            $this->setFlashMessage('Supplier ID is required.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Check if supplier has purchases
        $sql = "SELECT COUNT(*) as total FROM purchases WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $purchasesCount = $result->fetch_assoc()['total'];
        
        if ($purchasesCount > 0) {
            $this->setFlashMessage('Cannot delete supplier because they have purchase records. Please delete the purchases first.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Delete supplier
        $sql = "DELETE FROM suppliers WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->setFlashMessage('Supplier deleted successfully.', 'success');
            $this->redirect(BASE_URL . '/suppliers');
        } else {
            $this->setFlashMessage('Failed to delete supplier. Please try again.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
    }
    
    /**
     * Import action - import suppliers from CSV
     */
    public function import() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to import suppliers.', 'danger');
            $this->redirect(BASE_URL . '/suppliers');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Check if file is uploaded
            if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                $this->setFlashMessage('Please select a CSV file to import.', 'danger');
                $this->redirect(BASE_URL . '/suppliers/import');
            }
            
            // Check file type
            $fileName = $_FILES['csv_file']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            if ($fileExt !== 'csv') {
                $this->setFlashMessage('Invalid file type. Please upload a CSV file.', 'danger');
                $this->redirect(BASE_URL . '/suppliers/import');
            }
            
            // Open file
            $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
            
            if (!$file) {
                $this->setFlashMessage('Failed to open file. Please try again.', 'danger');
                $this->redirect(BASE_URL . '/suppliers/import');
            }
            
            // Read header row
            $header = fgetcsv($file);
            
            // Check if header row is valid
            $requiredColumns = ['name', 'phone'];
            $missingColumns = array_diff($requiredColumns, $header);
            
            if (!empty($missingColumns)) {
                $this->setFlashMessage('CSV file is missing required columns: ' . implode(', ', $missingColumns), 'danger');
                fclose($file);
                $this->redirect(BASE_URL . '/suppliers/import');
            }
            
            // Get column indexes
            $columnIndexes = [];
            foreach ($header as $index => $column) {
                $columnIndexes[$column] = $index;
            }
            
            // Start transaction
            $this->conn->begin_transaction();
            
            try {
                $rowCount = 0;
                $errorCount = 0;
                $errors = [];
                
                // Read data rows
                while (($row = fgetcsv($file)) !== false) {
                    $rowCount++;
                    
                    // Get data from row
                    $name = $row[$columnIndexes['name']];
                    $phone = $row[$columnIndexes['phone']];
                    $email = isset($columnIndexes['email']) ? $row[$columnIndexes['email']] : '';
                    $address = isset($columnIndexes['address']) ? $row[$columnIndexes['address']] : '';
                    
                    // Validate data
                    $rowErrors = [];
                    
                    if (empty($name)) {
                        $rowErrors[] = 'Name is required';
                    }
                    
                    if (empty($phone)) {
                        $rowErrors[] = 'Phone is required';
                    } else {
                        // Check if phone already exists
                        $sql = "SELECT id FROM suppliers WHERE phone = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("s", $phone);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            $rowErrors[] = 'Phone number already exists';
                        }
                    }
                    
                    if (!empty($email)) {
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $rowErrors[] = 'Invalid email format';
                        } else {
                            // Check if email already exists
                            $sql = "SELECT id FROM suppliers WHERE email = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("s", $email);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if ($result->num_rows > 0) {
                                $rowErrors[] = 'Email already exists';
                            }
                        }
                    }
                    
                    if (!empty($rowErrors)) {
                        $errorCount++;
                        $errors[] = "Row $rowCount: " . implode(', ', $rowErrors);
                        continue;
                    }
                    
                    // Insert supplier into database
                    $sql = "INSERT INTO suppliers (name, email, phone, address) VALUES (?, ?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("ssss", $name, $email, $phone, $address);
                    
                    if (!$stmt->execute()) {
                        $errorCount++;
                        $errors[] = "Row $rowCount: Failed to insert supplier";
                    }
                }
                
                // Commit transaction
                $this->conn->commit();
                
                // Close file
                fclose($file);
                
                // Set flash message
                if ($errorCount > 0) {
                    $this->setFlashMessage("Import completed with $errorCount errors. Successfully imported " . ($rowCount - $errorCount) . " suppliers.", 'warning');
                    $this->set('errors', $errors);
                    $this->render('suppliers/import');
                } else {
                    $this->setFlashMessage("Successfully imported $rowCount suppliers.", 'success');
                    $this->redirect(BASE_URL . '/suppliers');
                }
            } catch (Exception $e) {
                // Rollback transaction
                $this->conn->rollback();
                
                // Close file
                fclose($file);
                
                // Set flash message
                $this->setFlashMessage('Import failed: ' . $e->getMessage(), 'danger');
                $this->redirect(BASE_URL . '/suppliers/import');
            }
        } else {
            // Render import view
            $this->render('suppliers/import');
        }
    }
    
    /**
     * Export action - export suppliers to CSV
     */
    public function export() {
        // Get all suppliers
        $sql = "SELECT * FROM suppliers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        
        // Create CSV file
        $filename = 'suppliers_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Create file pointer
        $output = fopen('php://output', 'w');
        
        // Write header row
        fputcsv($output, ['id', 'name', 'email', 'phone', 'address', 'created_at', 'updated_at']);
        
        // Write data rows
        while ($row = $result->fetch_assoc()) {
            fputcsv($output, $row);
        }
        
        // Close file pointer
        fclose($output);
        exit;
    }
}
?>