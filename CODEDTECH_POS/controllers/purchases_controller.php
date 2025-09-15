<?php
// Purchases controller

require_once __DIR__ . '/base_controller.php';

class PurchasesController extends BaseController {
    /**
     * Index action - list all purchases
     */
    public function index() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view purchases.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        // Get current page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        
        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        // Get date range filter
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';
        
        // Get status filter
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;
        
        // Build query
        $sql = "SELECT p.*, s.name as supplier_name, u.full_name as user_name 
                FROM purchases p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM purchases p WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (p.reference_no LIKE ? OR s.name LIKE ? OR u.full_name LIKE ?)";
            $countSql .= " AND (p.reference_no LIKE ? OR p.supplier_id IN (SELECT id FROM suppliers WHERE name LIKE ?) OR p.user_id IN (SELECT id FROM users WHERE full_name LIKE ?))";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }
        
        // Add date range condition
        if (!empty($startDate)) {
            $sql .= " AND DATE(p.date) >= ?";
            $countSql .= " AND DATE(p.date) >= ?";
            $params[] = $startDate;
            $types .= "s";
        }
        
        if (!empty($endDate)) {
            $sql .= " AND DATE(p.date) <= ?";
            $countSql .= " AND DATE(p.date) <= ?";
            $params[] = $endDate;
            $types .= "s";
        }
        
        // Add status condition
        if (!empty($status)) {
            $sql .= " AND p.status = ?";
            $countSql .= " AND p.status = ?";
            $params[] = $status;
            $types .= "s";
        }
        
        // Add order by
        $sql .= " ORDER BY p.date DESC, p.id DESC";
        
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
        
        // Fetch purchases
        $purchases = [];
        while ($row = $result->fetch_assoc()) {
            $purchases[] = $row;
        }
        
        // Set view data
        $this->set('purchases', $purchases);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('status', $status);
        
        // Render purchases index view
        $this->render('purchases/index');
    }
    
    /**
     * View action - view a single purchase
     */
    public function view($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view purchases.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Purchase ID is required.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        // Get purchase
        $sql = "SELECT p.*, s.name as supplier_name, s.phone as supplier_phone, s.email as supplier_email, s.address as supplier_address, u.full_name as user_name 
                FROM purchases p 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Purchase not found.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        $purchase = $result->fetch_assoc();
        
        // Get purchase items
        $sql = "SELECT pi.*, p.name as product_name, p.barcode 
                FROM purchase_items pi 
                JOIN products p ON pi.product_id = p.id 
                WHERE pi.purchase_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $purchaseItems = [];
        while ($row = $result->fetch_assoc()) {
            $purchaseItems[] = $row;
        }
        
        // Set view data
        $this->set('purchase', $purchase);
        $this->set('purchaseItems', $purchaseItems);
        
        // Render purchase view
        $this->render('purchases/view');
    }
    
    /**
     * Create action - create a new purchase
     */
    public function create() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to create purchases.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        // Get all suppliers
        $sql = "SELECT id, name, phone FROM suppliers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $suppliers = [];
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
        
        // Get all products
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active' 
                ORDER BY p.name ASC";
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        // Set view data
        $this->set('suppliers', $suppliers);
        $this->set('products', $products);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $supplierId = $this->getPost('supplier_id');
            $referenceNo = $this->getPost('reference_no');
            $date = $this->getPost('date');
            $status = $this->getPost('status');
            $note = $this->getPost('note');
            
            // Get product items
            $productIds = $this->getPost('product_id');
            $quantities = $this->getPost('quantity');
            $costs = $this->getPost('cost');
            
            // Validate form data
            $errors = [];
            
            if (empty($supplierId)) {
                $errors['supplier_id'] = 'Supplier is required';
            }
            
            if (empty($date)) {
                $errors['date'] = 'Date is required';
            }
            
            if (empty($status) || !in_array($status, ['received', 'pending', 'ordered'])) {
                $errors['status'] = 'Invalid status';
            }
            
            if (empty($productIds) || !is_array($productIds) || count($productIds) === 0) {
                $errors['products'] = 'Please add at least one product';
            }
            
            // Validate product items
            $items = [];
            $total = 0;
            
            if (empty($errors['products'])) {
                for ($i = 0; $i < count($productIds); $i++) {
                    $productId = $productIds[$i];
                    $quantity = $quantities[$i];
                    $cost = $costs[$i];
                    
                    if (empty($productId) || empty($quantity) || empty($cost)) {
                        $errors['products'] = 'All product fields are required';
                        break;
                    }
                    
                    if (!is_numeric($quantity) || $quantity <= 0) {
                        $errors['products'] = 'Quantity must be a positive number';
                        break;
                    }
                    
                    if (!is_numeric($cost) || $cost <= 0) {
                        $errors['products'] = 'Cost must be a positive number';
                        break;
                    }
                    
                    // Check if product exists
                    $sql = "SELECT * FROM products WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("i", $productId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows === 0) {
                        $errors['products'] = 'Product not found';
                        break;
                    }
                    
                    $items[] = [
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'cost' => $cost,
                        'total' => $quantity * $cost
                    ];
                    
                    $total += $quantity * $cost;
                }
            }
            
            if (empty($errors)) {
                // Generate reference number if not provided
                if (empty($referenceNo)) {
                    $referenceNo = 'PO-' . date('Ymd') . '-' . rand(1000, 9999);
                }
                
                // Start transaction
                $this->conn->begin_transaction();
                
                try {
                    // Insert purchase into database
                    $sql = "INSERT INTO purchases (supplier_id, user_id, reference_no, date, total, status, note) VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
                    $userId = getCurrentUserId();
                    $stmt->bind_param("iissdss", $supplierId, $userId, $referenceNo, $date, $total, $status, $note);
                    
                    if (!$stmt->execute()) {
                        throw new Exception('Failed to create purchase');
                    }
                    
                    $purchaseId = $this->conn->insert_id;
                    
                    // Insert purchase items
                    foreach ($items as $item) {
                        $sql = "INSERT INTO purchase_items (purchase_id, product_id, quantity, cost, total) VALUES (?, ?, ?, ?, ?)";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("iiddd", $purchaseId, $item['product_id'], $item['quantity'], $item['cost'], $item['total']);
                        
                        if (!$stmt->execute()) {
                            throw new Exception('Failed to create purchase item');
                        }
                        
                        // Update product cost and quantity if status is received
                        if ($status === 'received') {
                            // Get current product
                            $sql = "SELECT * FROM products WHERE id = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("i", $item['product_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $product = $result->fetch_assoc();
                            
                            // Calculate new average cost
                            $oldTotalValue = $product['quantity'] * $product['cost_price'];
                            $newTotalValue = $item['quantity'] * $item['cost'];
                            $newQuantity = $product['quantity'] + $item['quantity'];
                            $newCost = ($oldTotalValue + $newTotalValue) / $newQuantity;
                            
                            // Update product
                            $sql = "UPDATE products SET quantity = quantity + ?, cost_price = ? WHERE id = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ddi", $item['quantity'], $newCost, $item['product_id']);
                            
                            if (!$stmt->execute()) {
                                throw new Exception('Failed to update product');
                            }
                        }
                    }
                    
                    // Commit transaction
                    $this->conn->commit();
                    
                    // Purchase created successfully
                    $this->setFlashMessage('Purchase created successfully.', 'success');
                    $this->redirect(BASE_URL . '/purchases/view/' . $purchaseId);
                } catch (Exception $e) {
                    // Rollback transaction
                    $this->conn->rollback();
                    
                    // Purchase creation failed
                    $this->setFlashMessage('Purchase creation failed: ' . $e->getMessage(), 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'supplier_id' => $supplierId,
                'reference_no' => $referenceNo,
                'date' => $date,
                'status' => $status,
                'note' => $note,
                'items' => $items
            ]);
        } else {
            // Set default values
            $this->set('form_data', [
                'supplier_id' => '',
                'reference_no' => '',
                'date' => date('Y-m-d'),
                'status' => 'received',
                'note' => '',
                'items' => []
            ]);
        }
        
        // Render purchase create view
        $this->render('purchases/create');
    }
    
    /**
     * Edit action - edit an existing purchase
     */
    public function edit($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit purchases.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Purchase ID is required.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        // Get purchase
        $sql = "SELECT * FROM purchases WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Purchase not found.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        $purchase = $result->fetch_assoc();
        
        // Get purchase items
        $sql = "SELECT pi.*, p.name as product_name 
                FROM purchase_items pi 
                JOIN products p ON pi.product_id = p.id 
                WHERE pi.purchase_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $purchaseItems = [];
        while ($row = $result->fetch_assoc()) {
            $purchaseItems[] = $row;
        }
        
        // Get all suppliers
        $sql = "SELECT id, name, phone FROM suppliers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $suppliers = [];
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
        
        // Set view data
        $this->set('purchase', $purchase);
        $this->set('purchaseItems', $purchaseItems);
        $this->set('suppliers', $suppliers);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $supplierId = $this->getPost('supplier_id');
            $referenceNo = $this->getPost('reference_no');
            $date = $this->getPost('date');
            $status = $this->getPost('status');
            $note = $this->getPost('note');
            
            // Validate form data
            $errors = [];
            
            if (empty($supplierId)) {
                $errors['supplier_id'] = 'Supplier is required';
            }
            
            if (empty($date)) {
                $errors['date'] = 'Date is required';
            }
            
            if (empty($status) || !in_array($status, ['received', 'pending', 'ordered'])) {
                $errors['status'] = 'Invalid status';
            }
            
            if (empty($errors)) {
                // Check if status is changing to received
                $statusChangingToReceived = $purchase['status'] !== 'received' && $status === 'received';
                
                // Start transaction
                $this->conn->begin_transaction();
                
                try {
                    // Update purchase in database
                    $sql = "UPDATE purchases SET supplier_id = ?, reference_no = ?, date = ?, status = ?, note = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("issssi", $supplierId, $referenceNo, $date, $status, $note, $id);
                    
                    if (!$stmt->execute()) {
                        throw new Exception('Failed to update purchase');
                    }
                    
                    // If status is changing to received, update product quantities
                    if ($statusChangingToReceived) {
                        foreach ($purchaseItems as $item) {
                            // Get current product
                            $sql = "SELECT * FROM products WHERE id = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("i", $item['product_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $product = $result->fetch_assoc();
                            
                            // Calculate new average cost
                            $oldTotalValue = $product['quantity'] * $product['cost_price'];
                            $newTotalValue = $item['quantity'] * $item['cost'];
                            $newQuantity = $product['quantity'] + $item['quantity'];
                            $newCost = ($oldTotalValue + $newTotalValue) / $newQuantity;
                            
                            // Update product
                            $sql = "UPDATE products SET quantity = quantity + ?, cost_price = ? WHERE id = ?";
                            $stmt = $this->conn->prepare($sql);
                            $stmt->bind_param("ddi", $item['quantity'], $newCost, $item['product_id']);
                            
                            if (!$stmt->execute()) {
                                throw new Exception('Failed to update product');
                            }
                        }
                    }
                    
                    // Commit transaction
                    $this->conn->commit();
                    
                    // Purchase updated successfully
                    $this->setFlashMessage('Purchase updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/purchases/view/' . $id);
                } catch (Exception $e) {
                    // Rollback transaction
                    $this->conn->rollback();
                    
                    // Purchase update failed
                    $this->setFlashMessage('Purchase update failed: ' . $e->getMessage(), 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'supplier_id' => $supplierId,
                'reference_no' => $referenceNo,
                'date' => $date,
                'status' => $status,
                'note' => $note
            ]);
        } else {
            // Pre-fill form with purchase data
            $this->set('form_data', [
                'supplier_id' => $purchase['supplier_id'],
                'reference_no' => $purchase['reference_no'],
                'date' => $purchase['date'],
                'status' => $purchase['status'],
                'note' => $purchase['note']
            ]);
        }
        
        // Render purchase edit view
        $this->render('purchases/edit');
    }
    
    /**
     * Delete action - delete a purchase
     */
    public function delete($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete purchases.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Purchase ID is required.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        // Get purchase
        $sql = "SELECT * FROM purchases WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Purchase not found.', 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
        
        $purchase = $result->fetch_assoc();
        
        // Get purchase items
        $sql = "SELECT * FROM purchase_items WHERE purchase_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $purchaseItems = [];
        while ($row = $result->fetch_assoc()) {
            $purchaseItems[] = $row;
        }
        
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // If purchase status is received, reverse product quantities
            if ($purchase['status'] === 'received') {
                foreach ($purchaseItems as $item) {
                    // Get current product
                    $sql = "SELECT * FROM products WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("i", $item['product_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows === 0) {
                        throw new Exception('Product not found');
                    }
                    
                    $product = $result->fetch_assoc();
                    
                    // Check if product has enough quantity
                    if ($product['quantity'] < $item['quantity']) {
                        throw new Exception('Not enough stock for product: ' . $product['name']);
                    }
                    
                    // Update product quantity
                    $sql = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("di", $item['quantity'], $item['product_id']);
                    
                    if (!$stmt->execute()) {
                        throw new Exception('Failed to update product quantity');
                    }
                }
            }
            
            // Delete purchase items
            $sql = "DELETE FROM purchase_items WHERE purchase_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to delete purchase items');
            }
            
            // Delete purchase
            $sql = "DELETE FROM purchases WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to delete purchase');
            }
            
            // Commit transaction
            $this->conn->commit();
            
            // Purchase deleted successfully
            $this->setFlashMessage('Purchase deleted successfully.', 'success');
            $this->redirect(BASE_URL . '/purchases');
        } catch (Exception $e) {
            // Rollback transaction
            $this->conn->rollback();
            
            // Purchase deletion failed
            $this->setFlashMessage('Purchase deletion failed: ' . $e->getMessage(), 'danger');
            $this->redirect(BASE_URL . '/purchases');
        }
    }
    
    /**
     * Get product info via AJAX
     */
    public function getProductInfo() {
        // Check if request is AJAX
        if (!$this->isAjax()) {
            $this->renderJson(['error' => 'Invalid request']);
            return;
        }
        
        // Get product ID
        $productId = $this->getPost('product_id');
        
        if (!$productId) {
            $this->renderJson(['error' => 'Product ID is required']);
            return;
        }
        
        // Get product
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->renderJson(['error' => 'Product not found']);
            return;
        }
        
        $product = $result->fetch_assoc();
        
        // Return product info
        $this->renderJson([
            'id' => $product['id'],
            'name' => $product['name'],
            'cost' => $product['cost_price'],
            'current_quantity' => $product['quantity']
        ]);
    }
    
    /**
     * Search products via AJAX
     */
    public function searchProducts() {
        // Check if request is AJAX
        if (!$this->isAjax()) {
            $this->renderJson(['error' => 'Invalid request']);
            return;
        }
        
        // Get search query
        $query = $this->getPost('query');
        
        if (!$query) {
            $this->renderJson([]);
            return;
        }
        
        // Search products
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active' AND (p.name LIKE ? OR p.barcode LIKE ?) 
                ORDER BY p.name ASC 
                LIMIT 10";
        $stmt = $this->conn->prepare($sql);
        $searchParam = "%$query%";
        $stmt->bind_param("ss", $searchParam, $searchParam);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'category' => $row['category_name'],
                'cost' => $row['cost_price'],
                'current_quantity' => $row['quantity'],
                'barcode' => $row['barcode']
            ];
        }
        
        // Return products
        $this->renderJson($products);
    }
}
?>