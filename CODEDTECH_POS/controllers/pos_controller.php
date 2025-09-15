<?php
// POS controller

require_once __DIR__ . '/base_controller.php';

class PosController extends BaseController
{ 
    /**
     * Index action - display POS interface
     */
    public function index()     
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager', 'cashier'])) {
            $this->setFlashMessage('You do not have permission to access POS.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get all customers
        $sql = "SELECT id, name, phone FROM customers ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $customers = [];
        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }

        // Get all products with stock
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

        // Get all categories for filtering
        $sql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }

        // Get next invoice number
        $sql = "SELECT MAX(CAST(SUBSTRING(invoice_number, 5) AS UNSIGNED)) as last_number FROM sales";
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        $lastNumber = $row['last_number'] ?? 0;
        $nextInvoiceNumber = 'INV-' . str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);

        // Set view data
        $this->set('customers', $customers);
        $this->set('products', $products);
        $this->set('categories', $categories);
        $this->set('nextInvoiceNumber', $nextInvoiceNumber);

        // Render POS view
        $this->render('pos/index');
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

        // Get product info
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?";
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
        $this->renderJson(['product' => $product]);
    }

    /**
     * Get product by barcode via AJAX
     */
    public function getProductByBarcode()
    {
        // Check if request is AJAX
        if (!$this->isAjax()) {
            $this->renderJson(['error' => 'Invalid request']);
            return;
        }

        // Get barcode
        $barcode = $this->getPost('barcode');

        if (!$barcode) {
            $this->renderJson(['error' => 'Barcode is required']);
            return;
        }

        // Get product info
        $sql = "SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.barcode = ? AND p.status = 'active' AND p.quantity > 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $barcode);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->renderJson(['error' => 'Product not found or out of stock']);
            return;
        }

        $product = $result->fetch_assoc();

        // Return product info
        $this->renderJson(['product' => $product]);
    }

    /**
     * Process sale via AJAX
     */
    public function processSale()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager', 'cashier'])) {
            $this->renderJson(['error' => 'You do not have permission to create sales']);
            return;
        }

        // Check if request is AJAX
        if (!$this->isAjax()) {
            $this->renderJson(['error' => 'Invalid request']);
            return;
        }

        // Get JSON data from request body
        $rawInput = file_get_contents('php://input');
        file_put_contents('debug_request.log', "Raw request: " . $rawInput . "\n", FILE_APPEND);

        $jsonData = json_decode($rawInput, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            file_put_contents('debug_request.log', "JSON decode error: " . json_last_error_msg() . "\n", FILE_APPEND);
            $this->renderJson(['error' => 'Invalid JSON data: ' . json_last_error_msg()]);
            return;
        }

        // Extract data from JSON
        $customerId = $jsonData['customer_id'] ?? '';
        $itemsJson = $jsonData['items'] ?? '';
        $subtotal = $jsonData['subtotal'] ?? 0;
        $discount = $jsonData['discount'] ?? 0;
        $tax = $jsonData['tax'] ?? 0;
        $total = $jsonData['total'] ?? 0;
        $paymentMethod = $jsonData['payment_method'] ?? '';
        $amountPaid = $jsonData['amount_paid'] ?? 0;
        $changeAmount = $jsonData['change_amount'] ?? 0;
        $note = $jsonData['note'] ?? '';
        $invoiceNumber = $jsonData['invoice_number'] ?? '';

        // Handle customer_id - set to NULL if empty or invalid
        if (empty($customerId) || $customerId === '' || $customerId === '0') {
            $customerId = null;
        }

        // Decode items JSON
        $items = json_decode($itemsJson, true);

        // Check if JSON decoding failed
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->renderJson(['error' => 'Invalid items data: ' . json_last_error_msg()]);
            return;
        }

        // Validate data
        if (empty($items)) {
            $this->renderJson(['error' => 'No items in cart']);
            return;
        }

        // Validate items structure
        foreach ($items as $item) {
            if (!isset($item['id'], $item['quantity'], $item['price'])) {
                $this->renderJson(['error' => 'Invalid item structure in cart']);
                return;
            }
        }

        if ($total <= 0) {
            $this->renderJson(['error' => 'Invalid total amount']);
            return;
        }

        if ($amountPaid < $total) {
            $this->renderJson(['error' => 'Amount paid is less than total amount']);
            return;
        }

        // Start transaction
        $this->conn->begin_transaction();

        try {
            // Get current user
            $user = getCurrentUser();
            $userId = $user['id'];

            // Insert sale
            // Calculate discount and tax amounts
            $discountAmount = 0; // Assuming no discount logic yet
            $taxAmount = $subtotal * 0.08; // Assuming 8% tax rate

            // Build SQL query based on whether customer_id is NULL
            if ($customerId === null) {
                $sql = "INSERT INTO sales (invoice_number, customer_id, user_id, subtotal, discount_percentage, discount_amount, tax_percentage, tax_amount, total_amount, payment_method, notes, payment_status) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $paymentStatus = 'paid'; // Always paid in POS
                $discountPercentage = 0; // No discount applied
                $taxPercentage = 8.0; // 8% tax
                $stmt->bind_param("siddddddsss", $invoiceNumber, $userId, $subtotal, $discountPercentage, $discountAmount, $taxPercentage, $taxAmount, $total, $paymentMethod, $note, $paymentStatus);
            } else {
                $sql = "INSERT INTO sales (invoice_number, customer_id, user_id, subtotal, discount_percentage, discount_amount, tax_percentage, tax_amount, total_amount, payment_method, notes, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $paymentStatus = 'paid'; // Always paid in POS
                $discountPercentage = 0; // No discount applied
                $taxPercentage = 8.0; // 8% tax
                $stmt->bind_param("siiddddddsss", $invoiceNumber, $customerId, $userId, $subtotal, $discountPercentage, $discountAmount, $taxPercentage, $taxAmount, $total, $paymentMethod, $note, $paymentStatus);
            }
            $stmt->execute();

            // Get sale ID
            $saleId = $this->conn->insert_id;

            // Insert sale items
            $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);

            foreach ($items as $item) {
                $productId = $item['id'];
                $quantity = $item['quantity'];
                $unitPrice = $item['price'];
                $subtotal = $quantity * $unitPrice;

                $stmt->bind_param("iiddd", $saleId, $productId, $quantity, $unitPrice, $subtotal);
                $stmt->execute();

                // Update product quantity
                $sql2 = "UPDATE products SET quantity = quantity - ? WHERE id = ?";
                $stmt2 = $this->conn->prepare($sql2);
                $stmt2->bind_param("di", $quantity, $productId);
                $stmt2->execute();
            }

            // Commit transaction
            $this->conn->commit();

            // Return success
            $this->renderJson([
                'success' => true,
                'message' => 'Sale completed successfully',
                'sale_id' => $saleId,
                'invoice_number' => $invoiceNumber
            ]);
        } catch (Exception $e) {
            // Rollback transaction
            $this->conn->rollback();

            // Return error
            $this->renderJson(['error' => 'Sale failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Get receipt data for printing
     */
    public function receipt($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager', 'cashier'])) {
            $this->setFlashMessage('You do not have permission to view receipts.', 'danger');
            $this->redirect(BASE_URL);
        }

        if (!$id) {
            $this->setFlashMessage('Sale ID is required.', 'danger');
            $this->redirect(BASE_URL . '/pos');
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
            $this->redirect(BASE_URL . '/pos');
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
        $sql = "SELECT * FROM settings";
        $result = $this->conn->query($sql);
        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['name']] = $row['value'];
        }

        // Set view data
        $this->set('sale', $sale);
        $this->set('saleItems', $saleItems);
        $this->set('settings', $settings);

        // Render receipt view
        $this->render('pos/receipt');
    }
}