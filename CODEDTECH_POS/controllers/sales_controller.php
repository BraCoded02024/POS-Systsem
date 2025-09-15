<?php
// Sales controller

require_once __DIR__ . '/base_controller.php';

class SalesController extends BaseController
{
    /**
     * Index action - list all sales
     */
    public function index()
    {
        // Get current page
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $page = max(1, $page);

        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        // Get date range filter
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';

        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;

        // Build query
        $sql = "SELECT s.*, c.name as customer_name, u.full_name as user_name 
                FROM sales s 
                LEFT JOIN customers c ON s.customer_id = c.id 
                LEFT JOIN users u ON s.user_id = u.id 
                WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM sales s WHERE 1=1";
        $params = [];
        $types = "";

        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (s.invoice_number LIKE ? OR c.name LIKE ? OR u.full_name LIKE ?)";
            $countSql .= " AND (s.invoice_number LIKE ? OR s.customer_id IN (SELECT id FROM customers WHERE name LIKE ?) OR s.user_id IN (SELECT id FROM users WHERE full_name LIKE ?))";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }

        // Add date range condition
        if (!empty($startDate)) {
            $sql .= " AND DATE(s.created_at) >= ?";
            $countSql .= " AND DATE(s.created_at) >= ?";
            $params[] = $startDate;
            $types .= "s";
        }

        if (!empty($endDate)) {
            $sql .= " AND DATE(s.created_at) <= ?";
            $countSql .= " AND DATE(s.created_at) <= ?";
            $params[] = $endDate;
            $types .= "s";
        }

        // Add order by
        $sql .= " ORDER BY s.created_at DESC";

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

        // Fetch sales
        $sales = [];
        while ($row = $result->fetch_assoc()) {
            $sales[] = $row;
        }

        // Set view data
        $this->set('sales', $sales);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);

        // Render sales index view
        $this->render('sales/index');
    }

    /**
     * View action - view a single sale
     */
    public function view($id = null)
    {
        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale
        $sql = "SELECT s.*, c.name as customer_name, c.phone as customer_phone, c.email as customer_email, c.address as customer_address, u.full_name as user_name 
                FROM sales s 
                LEFT JOIN customers c ON s.customer_id = c.id 
                LEFT JOIN users u ON s.user_id = u.id 
                WHERE s.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('Sale not found.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        $sale = $result->fetch_assoc();

        // Get sale items
        $sql = "SELECT si.*, p.name as product_name, p.barcode 
                FROM sale_items si 
                JOIN products p ON si.product_id = p.id 
                WHERE si.sale_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $saleItems = [];
        while ($row = $result->fetch_assoc()) {
            $saleItems[] = $row;
        }

        // Set view data
        $this->set('sale', $sale);
        $this->set('saleItems', $saleItems);

        // Render sale view
        $this->render('sales/view');
    }

    /**
     * Create action - create a new sale
     */
    public function create()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager', 'cashier'])) {
            $this->setFlashMessage('You do not have permission to create sales.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get all customers
        $sql = "SELECT id, name, phone FROM customers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $customers = [];
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }

        // Get all products
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active' AND p.quantity > 0 
                ORDER BY p.name ASC";
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        // Set view data
        $this->set('customers', $customers);
        $this->set('products', $products);

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $customerId = $this->getPost('customer_id');
            $discount = $this->getPost('discount');
            $tax = $this->getPost('tax');
            $paymentMethod = $this->getPost('payment_method');
            $paymentStatus = $this->getPost('payment_status');
            $note = $this->getPost('note');

            // Get product items
            $productIds = $this->getPost('product_id');
            $quantities = $this->getPost('quantity');
            $prices = $this->getPost('price');

            // Validate form data
            $errors = [];

            if (empty($productIds) || !is_array($productIds) || count($productIds) === 0) {
                $errors['products'] = 'Please add at least one product';
            }

            if (!is_numeric($discount)) {
                $errors['discount'] = 'Discount must be a number';
            }

            if (!is_numeric($tax)) {
                $errors['tax'] = 'Tax must be a number';
            }

            // Validate product items
            $items = [];
            $subtotal = 0;

            if (empty($errors['products'])) {
                for ($i = 0; $i < count($productIds); $i++) {
                    $productId = $productIds[$i];
                    $quantity = $quantities[$i];
                    $price = $prices[$i];

                    if (empty($productId) || empty($quantity) || empty($price)) {
                        $errors['products'] = 'All product fields are required';
                        break;
                    }

                    if (!is_numeric($quantity) || $quantity <= 0) {
                        $errors['products'] = 'Quantity must be a positive number';
                        break;
                    }

                    if (!is_numeric($price) || $price <= 0) {
                        $errors['products'] = 'Price must be a positive number';
                        break;
                    }

                    // Check if product exists and has enough stock
                    $sql = "SELECT * FROM products WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("i", $productId);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows === 0) {
                        $errors['products'] = 'Product not found';
                        break;
                    }

                    $product = $result->fetch_assoc();

                    if ($product['quantity'] < $quantity) {
                        $errors['products'] = 'Not enough stock for product: ' . $product['name'];
                        break;
                    }

                    $items[] = [
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'price' => $price,
                        'total' => $quantity * $price
                    ];

                    $subtotal += $quantity * $price;
                }
            }

            if (empty($errors)) {
                // Calculate totals
                $discountAmount = ($discount / 100) * $subtotal;
                $taxAmount = ($tax / 100) * ($subtotal - $discountAmount);
                $total = $subtotal - $discountAmount + $taxAmount;

                // Generate invoice number
                $invoiceNumber = generateInvoiceNumber();

                // Start transaction
                $this->conn->begin_transaction();

                try {
                    // Insert sale into database
                    $sql = "INSERT INTO sales (customer_id, user_id, invoice_number, subtotal, discount_percentage, discount_amount, tax_percentage, tax_amount, total_amount, payment_method, payment_status, notes)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
                    $userId = getCurrentUserId();
                    $stmt->bind_param("iisdddddsss", $customerId, $userId, $invoiceNumber, $subtotal, $discount, $discountAmount, $tax, $taxAmount, $total, $paymentMethod, $paymentStatus, $note);

                    if (!$stmt->execute()) {
                        throw new Exception('Failed to create sale');
                    }

                    $saleId = $this->conn->insert_id;

                    // Insert sale items
                    foreach ($items as $item) {
                        $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("iiddd", $saleId, $item['product_id'], $item['quantity'], $item['price'], $item['total']);

                        if (!$stmt->execute()) {
                            throw new Exception('Failed to create sale item');
                        }

                        // Update product quantity
                        $sql = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("di", $item['quantity'], $item['product_id']);

                        if (!$stmt->execute()) {
                            throw new Exception('Failed to update product quantity');
                        }
                    }

                    // Commit transaction
                    $this->conn->commit();

                    // Sale created successfully
                    $this->setFlashMessage('Sale created successfully.', 'success');
                    $this->redirect(BASE_URL . '/sales/view/' . $saleId);
                } catch (Exception $e) {
                    // Rollback transaction
                    $this->conn->rollback();

                    // Sale creation failed
                    $this->setFlashMessage('Sale creation failed: ' . $e->getMessage(), 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'customer_id' => $customerId,
                'discount' => $discount,
                'tax' => $tax,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'note' => $note,
                'items' => $items
            ]);
        } else {
            // Set default values
            $this->set('form_data', [
                'customer_id' => '',
                'discount' => getSetting('default_discount', 0),
                'tax' => getSetting('default_tax', 0),
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'note' => '',
                'items' => []
            ]);
        }

        // Render sale create view
        $this->render('sales/create');
    }

    /**
     * Edit action - edit an existing sale
     */
    public function edit($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit sales.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale
        $sql = "SELECT * FROM sales WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('Sale not found.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        $sale = $result->fetch_assoc();

        // Get sale items
        $sql = "SELECT si.*, p.name as product_name 
                FROM sale_items si 
                JOIN products p ON si.product_id = p.id 
                WHERE si.sale_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $saleItems = [];
        while ($row = $result->fetch_assoc()) {
            $saleItems[] = $row;
        }

        // Get all customers
        $sql = "SELECT id, name, phone FROM customers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $customers = [];
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }

        // Set view data
        $this->set('sale', $sale);
        $this->set('saleItems', $saleItems);
        $this->set('customers', $customers);

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $customerId = $this->getPost('customer_id');
            $paymentMethod = $this->getPost('payment_method');
            $paymentStatus = $this->getPost('payment_status');
            $note = $this->getPost('note');

            // Validate form data
            $errors = [];

            if (empty($errors)) {
                // Update sale in database
                $sql = "UPDATE sales SET customer_id = ?, payment_method = ?, payment_status = ?, note = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("isssi", $customerId, $paymentMethod, $paymentStatus, $note, $id);

                if ($stmt->execute()) {
                    // Sale updated successfully
                    $this->setFlashMessage('Sale updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/sales/view/' . $id);
                } else {
                    // Sale update failed
                    $this->setFlashMessage('Sale update failed. Please try again.', 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'customer_id' => $customerId,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'note' => $note
            ]);
        } else {
            // Pre-fill form with sale data
            $this->set('form_data', [
                'customer_id' => $sale['customer_id'],
                'payment_method' => $sale['payment_method'],
                'payment_status' => $sale['payment_status'],
                'note' => $sale['note']
            ]);
        }

        // Render sale edit view
        $this->render('sales/edit');
    }

    /**
     * Delete action - delete a sale
     */
    public function delete($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete sales.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale
        $sql = "SELECT * FROM sales WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('Sale not found.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale items
        $sql = "SELECT * FROM sale_items WHERE sale_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $saleItems = [];
        while ($row = $result->fetch_assoc()) {
            $saleItems[] = $row;
        }

        // Start transaction
        $this->conn->begin_transaction();

        try {
            // Restore product quantities
            foreach ($saleItems as $item) {
                $sql = "UPDATE products SET quantity = quantity + ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("di", $item['quantity'], $item['product_id']);

                if (!$stmt->execute()) {
                    throw new Exception('Failed to restore product quantity');
                }
            }

            // Delete sale items
            $sql = "DELETE FROM sale_items WHERE sale_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                throw new Exception('Failed to delete sale items');
            }

            // Delete sale
            $sql = "DELETE FROM sales WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                throw new Exception('Failed to delete sale');
            }

            // Commit transaction
            $this->conn->commit();

            // Sale deleted successfully
            $this->setFlashMessage('Sale deleted successfully.', 'success');
            $this->redirect(BASE_URL . '/sales');
        } catch (Exception $e) {
            // Rollback transaction
            $this->conn->rollback();

            // Sale deletion failed
            $this->setFlashMessage('Sale deletion failed: ' . $e->getMessage(), 'danger');
            $this->redirect(BASE_URL . '/sales');
        }
    }

    /**
     * Invoice action - generate invoice for a sale
     */
    public function invoice($id = null)
    {
        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale
        $sql = "SELECT s.*, c.name as customer_name, c.phone as customer_phone, c.email as customer_email, c.address as customer_address, u.full_name as user_name 
                FROM sales s 
                LEFT JOIN customers c ON s.customer_id = c.id 
                LEFT JOIN users u ON s.user_id = u.id 
                WHERE s.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('Sale not found.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        $sale = $result->fetch_assoc();

        // Get sale items
        $sql = "SELECT si.*, p.name as product_name, p.barcode 
                FROM sale_items si 
                JOIN products p ON si.product_id = p.id 
                WHERE si.sale_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $saleItems = [];
        while ($row = $result->fetch_assoc()) {
            $saleItems[] = $row;
        }

        // Get company settings
        $settings = [
            'company_name' => getSetting('company_name', APP_NAME),
            'company_address' => getSetting('company_address', ''),
            'company_phone' => getSetting('company_phone', ''),
            'company_email' => getSetting('company_email', ''),
            'company_website' => getSetting('company_website', ''),
            'invoice_footer' => getSetting('invoice_footer', 'Thank you for your business!')
        ];

        // Set view data
        $this->set('sale', $sale);
        $this->set('saleItems', $saleItems);
        $this->set('settings', $settings);

        // Render invoice view
        $this->render('sales/invoice');
    }

    /**
     * Receipt action - generate receipt for a sale
     */
    public function receipt($id = null)
    {
        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        // Get sale
        $sql = "SELECT s.*, c.name as customer_name, c.phone as customer_phone, u.full_name as user_name 
                FROM sales s 
                LEFT JOIN customers c ON s.customer_id = c.id 
                LEFT JOIN users u ON s.user_id = u.id 
                WHERE s.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('Sale not found.', 'danger');
            $this->redirect(BASE_URL . '/sales');
        }

        $sale = $result->fetch_assoc();

        // Get sale items
        $sql = "SELECT si.*, p.name as product_name 
                FROM sale_items si 
                JOIN products p ON si.product_id = p.id 
                WHERE si.sale_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $saleItems = [];
        while ($row = $result->fetch_assoc()) {
            $saleItems[] = $row;
        }

        // Get company settings
        $settings = [
            'company_name' => getSetting('company_name', APP_NAME),
            'company_address' => getSetting('company_address', ''),
            'company_phone' => getSetting('company_phone', ''),
            'receipt_footer' => getSetting('receipt_footer', 'Thank you for your purchase!')
        ];

        // Set view data
        $this->set('sale', $sale);
        $this->set('saleItems', $saleItems);
        $this->set('settings', $settings);

        // Render receipt view
        $this->render('sales/receipt');
    }

    /**
     * Get product info via AJAX
     */
    public function getProductInfo()
    {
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
            'price' => $product['selling_price'],
            'quantity' => $product['quantity'],
            'max_quantity' => $product['quantity']
        ]);
    }

    /**
     * Search products via AJAX
     */
    public function searchProducts()
    {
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
                WHERE p.status = 'active' AND p.quantity > 0 AND (p.name LIKE ? OR p.barcode LIKE ?) 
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
                'price' => $row['selling_price'],
                'quantity' => $row['quantity'],
                'barcode' => $row['barcode']
            ];
        }

        // Return products
        $this->renderJson($products);
    }
}
?>