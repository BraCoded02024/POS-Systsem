<?php
// Products controller

require_once __DIR__ . '/base_controller.php';

class ProductsController extends BaseController {
    /**
     * Index action - list all products
     */
    public function index() {
        // Get current page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        
        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        // Get category filter
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
        
        // Get status filter
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;
        
        // Build query
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM products p WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.barcode LIKE ?)";
            $countSql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.barcode LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }
        
        // Add category condition
        if ($categoryId > 0) {
            $sql .= " AND p.category_id = ?";
            $countSql .= " AND p.category_id = ?";
            $params[] = $categoryId;
            $types .= "i";
        }
        
        // Add status condition
        if (!empty($status)) {
            $sql .= " AND p.status = ?";
            $countSql .= " AND p.status = ?";
            $params[] = $status;
            $types .= "s";
        }
        
        // Add order by
        $sql .= " ORDER BY p.name ASC";
        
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
        
        // Fetch products
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        // Get all categories for filter
        $categoriesSql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $categoriesResult = $this->conn->query($categoriesSql);
        $categories = [];
        while ($row = $categoriesResult->fetch_assoc()) {
            $categories[] = $row;
        }
        
        // Set view data
        $this->set('products', $products);
        $this->set('categories', $categories);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('categoryId', $categoryId);
        $this->set('status', $status);
        
        // Render products index view
        $this->render('products/index');
    }
    
    /**
     * View action - view a single product
     */
    public function view($id = null) {
        if (!$id) {
            $this->setFlashMessage('Product ID is required.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Get product
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Product not found.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        $product = $result->fetch_assoc();
        
        // Set view data
        $this->set('product', $product);
        
        // Render product view
        $this->render('products/view');
    }
    
    /**
     * Create action - create a new product
     */
    public function create() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to create products.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Get all categories
        $categoriesSql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $categoriesResult = $this->conn->query($categoriesSql);
        $categories = [];
        while ($row = $categoriesResult->fetch_assoc()) {
            $categories[] = $row;
        }
        
        // Set view data
        $this->set('categories', $categories);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $categoryId = $this->getPost('category_id');
            $description = $this->getPost('description');
            $barcode = $this->getPost('barcode');
            $costPrice = $this->getPost('cost_price');
            $sellingPrice = $this->getPost('selling_price');
            $quantity = $this->getPost('quantity');
            $reorderLevel = $this->getPost('reorder_level');
            $status = $this->getPost('status');
            
            // Validate form data
            $errors = $this->validateRequired(['name', 'category_id', 'cost_price', 'selling_price', 'quantity', 'reorder_level'], $_POST);
            
            // Validate numeric fields
            if (empty($errors['cost_price']) && !is_numeric($costPrice)) {
                $errors['cost_price'] = 'Cost price must be a number';
            }
            
            if (empty($errors['selling_price']) && !is_numeric($sellingPrice)) {
                $errors['selling_price'] = 'Selling price must be a number';
            }
            
            if (empty($errors['quantity']) && !is_numeric($quantity)) {
                $errors['quantity'] = 'Quantity must be a number';
            }
            
            if (empty($errors['reorder_level']) && !is_numeric($reorderLevel)) {
                $errors['reorder_level'] = 'Reorder level must be a number';
            }
            
            // Check if barcode already exists
            if (!empty($barcode)) {
                $sql = "SELECT id FROM products WHERE barcode = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $barcode);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['barcode'] = 'Barcode already exists';
                }
            }
            
            // Handle file upload
            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../' . UPLOAD_DIR . 'products/';
                
                // Create directory if it doesn't exist
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = basename($_FILES['image']['name']);
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $newFileName = uniqid() . '.' . $fileExt;
                $uploadFile = $uploadDir . $newFileName;
                
                // Check file type
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($fileExt, $allowedTypes)) {
                    $errors['image'] = 'Invalid file type. Allowed types: ' . implode(', ', $allowedTypes);
                }
                
                // Check file size
                if ($_FILES['image']['size'] > MAX_UPLOAD_SIZE) {
                    $errors['image'] = 'File size exceeds maximum limit of ' . (MAX_UPLOAD_SIZE / 1024 / 1024) . 'MB';
                }
                
                if (empty($errors['image'])) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                        $image = 'products/' . $newFileName;
                    } else {
                        $errors['image'] = 'Failed to upload image';
                    }
                }
            }
            
            if (empty($errors)) {
                // Insert product into database
                $sql = "INSERT INTO products (category_id, name, description, barcode, cost_price, selling_price, quantity, reorder_level, image, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("isssddiiis", $categoryId, $name, $description, $barcode, $costPrice, $sellingPrice, $quantity, $reorderLevel, $image, $status);
                
                if ($stmt->execute()) {
                    // Product created successfully
                    $this->setFlashMessage('Product created successfully.', 'success');
                    $this->redirect(BASE_URL . '/products');
                } else {
                    // Product creation failed
                    $this->setFlashMessage('Product creation failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'category_id' => $categoryId,
                'description' => $description,
                'barcode' => $barcode,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'quantity' => $quantity,
                'reorder_level' => $reorderLevel,
                'status' => $status
            ]);
        }
        
        // Render product create view
        $this->render('products/create');
    }
    
    /**
     * Edit action - edit an existing product
     */
    public function edit($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit products.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        if (!$id) {
            $this->setFlashMessage('Product ID is required.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Get product
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Product not found.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        $product = $result->fetch_assoc();
        
        // Get all categories
        $categoriesSql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $categoriesResult = $this->conn->query($categoriesSql);
        $categories = [];
        while ($row = $categoriesResult->fetch_assoc()) {
            $categories[] = $row;
        }
        
        // Set view data
        $this->set('product', $product);
        $this->set('categories', $categories);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $categoryId = $this->getPost('category_id');
            $description = $this->getPost('description');
            $barcode = $this->getPost('barcode');
            $costPrice = $this->getPost('cost_price');
            $sellingPrice = $this->getPost('selling_price');
            $quantity = $this->getPost('quantity');
            $reorderLevel = $this->getPost('reorder_level');
            $status = $this->getPost('status');
            
            // Validate form data
            $errors = $this->validateRequired(['name', 'category_id', 'cost_price', 'selling_price', 'quantity', 'reorder_level'], $_POST);
            
            // Validate numeric fields
            if (empty($errors['cost_price']) && !is_numeric($costPrice)) {
                $errors['cost_price'] = 'Cost price must be a number';
            }
            
            if (empty($errors['selling_price']) && !is_numeric($sellingPrice)) {
                $errors['selling_price'] = 'Selling price must be a number';
            }
            
            if (empty($errors['quantity']) && !is_numeric($quantity)) {
                $errors['quantity'] = 'Quantity must be a number';
            }
            
            if (empty($errors['reorder_level']) && !is_numeric($reorderLevel)) {
                $errors['reorder_level'] = 'Reorder level must be a number';
            }
            
            // Check if barcode already exists (for another product)
            if (!empty($barcode) && $barcode !== $product['barcode']) {
                $sql = "SELECT id FROM products WHERE barcode = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $barcode, $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['barcode'] = 'Barcode already exists';
                }
            }
            
            // Handle file upload
            $image = $product['image'];
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../' . UPLOAD_DIR . 'products/';
                
                // Create directory if it doesn't exist
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileName = basename($_FILES['image']['name']);
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $newFileName = uniqid() . '.' . $fileExt;
                $uploadFile = $uploadDir . $newFileName;
                
                // Check file type
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($fileExt, $allowedTypes)) {
                    $errors['image'] = 'Invalid file type. Allowed types: ' . implode(', ', $allowedTypes);
                }
                
                // Check file size
                if ($_FILES['image']['size'] > MAX_UPLOAD_SIZE) {
                    $errors['image'] = 'File size exceeds maximum limit of ' . (MAX_UPLOAD_SIZE / 1024 / 1024) . 'MB';
                }
                
                if (empty($errors['image'])) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                        // Delete old image if exists
                        if ($product['image'] && file_exists(__DIR__ . '/../' . UPLOAD_DIR . $product['image'])) {
                            unlink(__DIR__ . '/../' . UPLOAD_DIR . $product['image']);
                        }
                        
                        $image = 'products/' . $newFileName;
                    } else {
                        $errors['image'] = 'Failed to upload image';
                    }
                }
            }
            
            if (empty($errors)) {
                // Update product in database
                $sql = "UPDATE products SET category_id = ?, name = ?, description = ?, barcode = ?, cost_price = ?, selling_price = ?, quantity = ?, reorder_level = ?, image = ?, status = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("isssddiiisi", $categoryId, $name, $description, $barcode, $costPrice, $sellingPrice, $quantity, $reorderLevel, $image, $status, $id);
                
                if ($stmt->execute()) {
                    // Product updated successfully
                    $this->setFlashMessage('Product updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/products');
                } else {
                    // Product update failed
                    $this->setFlashMessage('Product update failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'category_id' => $categoryId,
                'description' => $description,
                'barcode' => $barcode,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'quantity' => $quantity,
                'reorder_level' => $reorderLevel,
                'status' => $status
            ]);
        } else {
            // Pre-fill form with product data
            $this->set('form_data', $product);
        }
        
        // Render product edit view
        $this->render('products/edit');
    }
    
    /**
     * Delete action - delete a product
     */
    public function delete($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete products.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        if (!$id) {
            $this->setFlashMessage('Product ID is required.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Get product
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Product not found.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        $product = $result->fetch_assoc();
        
        // Check if product is used in sales or purchases
        $sql = "SELECT COUNT(*) as total FROM sale_items WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $saleItemsCount = $result->fetch_assoc()['total'];
        
        $sql = "SELECT COUNT(*) as total FROM purchase_items WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $purchaseItemsCount = $result->fetch_assoc()['total'];
        
        if ($saleItemsCount > 0 || $purchaseItemsCount > 0) {
            // Product is used in sales or purchases, set status to inactive instead of deleting
            $sql = "UPDATE products SET status = 'inactive' WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $this->setFlashMessage('Product cannot be deleted because it is used in sales or purchases. It has been marked as inactive instead.', 'warning');
                $this->redirect(BASE_URL . '/products');
            } else {
                $this->setFlashMessage('Failed to update product status. Please try again.', 'danger');
                $this->redirect(BASE_URL . '/products');
            }
        } else {
            // Delete product
            $sql = "DELETE FROM products WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                // Delete product image if exists
                if ($product['image'] && file_exists(__DIR__ . '/../' . UPLOAD_DIR . $product['image'])) {
                    unlink(__DIR__ . '/../' . UPLOAD_DIR . $product['image']);
                }
                
                $this->setFlashMessage('Product deleted successfully.', 'success');
                $this->redirect(BASE_URL . '/products');
            } else {
                $this->setFlashMessage('Failed to delete product. Please try again.', 'danger');
                $this->redirect(BASE_URL . '/products');
            }
        }
    }
    
    /**
     * Barcode action - generate barcode for a product
     */
    public function barcode($id = null) {
        if (!$id) {
            $this->setFlashMessage('Product ID is required.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Get product
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Product not found.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        $product = $result->fetch_assoc();
        
        // Check if product has barcode
        if (empty($product['barcode'])) {
            $this->setFlashMessage('Product does not have a barcode.', 'danger');
            $this->redirect(BASE_URL . '/products/view/' . $id);
        }
        
        // Set view data
        $this->set('product', $product);
        
        // Render barcode view
        $this->render('products/barcode');
    }
    
    /**
     * Import action - import products from CSV
     */
    public function import() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to import products.', 'danger');
            $this->redirect(BASE_URL . '/products');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Check if file is uploaded
            if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                $this->setFlashMessage('Please select a CSV file to import.', 'danger');
                $this->redirect(BASE_URL . '/products/import');
            }
            
            // Check file type
            $fileName = $_FILES['csv_file']['name'];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            if ($fileExt !== 'csv') {
                $this->setFlashMessage('Invalid file type. Please upload a CSV file.', 'danger');
                $this->redirect(BASE_URL . '/products/import');
            }
            
            // Open file
            $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
            
            if (!$file) {
                $this->setFlashMessage('Failed to open file. Please try again.', 'danger');
                $this->redirect(BASE_URL . '/products/import');
            }
            
            // Read header row
            $header = fgetcsv($file);
            
            // Check if header row is valid
            $requiredColumns = ['name', 'category_id', 'cost_price', 'selling_price', 'quantity', 'reorder_level'];
            $missingColumns = array_diff($requiredColumns, $header);
            
            if (!empty($missingColumns)) {
                $this->setFlashMessage('CSV file is missing required columns: ' . implode(', ', $missingColumns), 'danger');
                fclose($file);
                $this->redirect(BASE_URL . '/products/import');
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
                    $categoryId = $row[$columnIndexes['category_id']];
                    $description = isset($columnIndexes['description']) ? $row[$columnIndexes['description']] : '';
                    $barcode = isset($columnIndexes['barcode']) ? $row[$columnIndexes['barcode']] : null;
                    $costPrice = $row[$columnIndexes['cost_price']];
                    $sellingPrice = $row[$columnIndexes['selling_price']];
                    $quantity = $row[$columnIndexes['quantity']];
                    $reorderLevel = $row[$columnIndexes['reorder_level']];
                    $status = isset($columnIndexes['status']) ? $row[$columnIndexes['status']] : 'active';
                    
                    // Validate data
                    $rowErrors = [];
                    
                    if (empty($name)) {
                        $rowErrors[] = 'Name is required';
                    }
                    
                    if (empty($categoryId)) {
                        $rowErrors[] = 'Category ID is required';
                    } else {
                        // Check if category exists
                        $sql = "SELECT id FROM categories WHERE id = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("i", $categoryId);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows === 0) {
                            $rowErrors[] = 'Category ID does not exist';
                        }
                    }
                    
                    if (!is_numeric($costPrice)) {
                        $rowErrors[] = 'Cost price must be a number';
                    }
                    
                    if (!is_numeric($sellingPrice)) {
                        $rowErrors[] = 'Selling price must be a number';
                    }
                    
                    if (!is_numeric($quantity)) {
                        $rowErrors[] = 'Quantity must be a number';
                    }
                    
                    if (!is_numeric($reorderLevel)) {
                        $rowErrors[] = 'Reorder level must be a number';
                    }
                    
                    if (!empty($barcode)) {
                        // Check if barcode already exists
                        $sql = "SELECT id FROM products WHERE barcode = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("s", $barcode);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            $rowErrors[] = 'Barcode already exists';
                        }
                    }
                    
                    if (!empty($rowErrors)) {
                        $errorCount++;
                        $errors[] = "Row $rowCount: " . implode(', ', $rowErrors);
                        continue;
                    }
                    
                    // Insert product into database
                    $sql = "INSERT INTO products (category_id, name, description, barcode, cost_price, selling_price, quantity, reorder_level, status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("isssddiss", $categoryId, $name, $description, $barcode, $costPrice, $sellingPrice, $quantity, $reorderLevel, $status);
                    
                    if (!$stmt->execute()) {
                        $errorCount++;
                        $errors[] = "Row $rowCount: Failed to insert product";
                    }
                }
                
                // Commit transaction
                $this->conn->commit();
                
                // Close file
                fclose($file);
                
                // Set flash message
                if ($errorCount > 0) {
                    $this->setFlashMessage("Import completed with $errorCount errors. Successfully imported " . ($rowCount - $errorCount) . " products.", 'warning');
                    $this->set('errors', $errors);
                    $this->render('products/import');
                } else {
                    $this->setFlashMessage("Successfully imported $rowCount products.", 'success');
                    $this->redirect(BASE_URL . '/products');
                }
            } catch (Exception $e) {
                // Rollback transaction
                $this->conn->rollback();
                
                // Close file
                fclose($file);
                
                // Set flash message
                $this->setFlashMessage('Import failed: ' . $e->getMessage(), 'danger');
                $this->redirect(BASE_URL . '/products/import');
            }
        } else {
            // Render import view
            $this->render('products/import');
        }
    }
    
    /**
     * Export action - export products to CSV
     */
    public function export() {
        // Get all products
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.name ASC";
        $result = $this->conn->query($sql);
        
        // Create CSV file
        $filename = 'products_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Create file pointer
        $output = fopen('php://output', 'w');
        
        // Write header row
        fputcsv($output, ['id', 'name', 'category_id', 'category_name', 'description', 'barcode', 'cost_price', 'selling_price', 'quantity', 'reorder_level', 'status', 'created_at', 'updated_at']);
        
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