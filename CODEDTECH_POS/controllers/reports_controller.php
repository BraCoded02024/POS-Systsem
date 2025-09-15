<?php
// Reports controller

require_once __DIR__ . '/base_controller.php';

class ReportsController extends BaseController
{
    /**
     * Index action - show reports dashboard
     */
    public function index()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Render reports index view
        $this->render('reports/index');
    }

    /**
     * Sales report
     */
    public function sales()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view sales reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get report type
        $reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'daily';

        // Get payment method filter
        $paymentMethod = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

        // Get user filter
        $userId = isset($_GET['user_id']) ? $_GET['user_id'] : '';

        // Build query
        $sql = "SELECT ";
        $groupBy = "";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $sql .= "DATE_FORMAT(created_at, '%Y-%m') as date_label, YEAR(created_at) as year, MONTH(created_at) as month";
                $groupBy = "GROUP BY YEAR(created_at), MONTH(created_at)";
                break;
            case 'yearly':
                $sql .= "YEAR(created_at) as date_label, YEAR(created_at) as year";
                $groupBy = "GROUP BY YEAR(created_at)";
                break;
            case 'daily':
            default:
                $sql .= "DATE(created_at) as date_label, DATE(created_at) as date";
                $groupBy = "GROUP BY DATE(created_at)";
                break;
        }

        $sql .= ", COUNT(*) as total_sales, SUM(total_amount) as total_amount, SUM(tax_amount) as total_tax,
                SUM(discount_amount) as total_discount, SUM(total_amount - tax_amount - discount_amount) as subtotal
                FROM sales
                WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status = 'paid'";

        $params = [$startDate, $endDate];
        $types = "ss";

        // Add payment method filter
        if (!empty($paymentMethod)) {
            $sql .= " AND payment_method = ?";
            $params[] = $paymentMethod;
            $types .= "s";
        }

        // Add user filter
        if (!empty($userId)) {
            $sql .= " AND user_id = ?";
            $params[] = $userId;
            $types .= "i";
        }

        // Add group by and order by
        $sql .= " $groupBy ORDER BY date_label ASC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Get total summary
        $totalSales = 0;
        $totalAmount = 0;
        $totalTax = 0;
        $totalDiscount = 0;
        $totalSubtotal = 0;

        foreach ($reportData as $row) {
            $totalSales += $row['total_sales'];
            $totalAmount += $row['total_amount'];
            $totalTax += $row['total_tax'];
            $totalDiscount += $row['total_discount'];
            $totalSubtotal += $row['subtotal'];
        }

        // Get all users for filter
        $sql = "SELECT id, full_name FROM users ORDER BY full_name ASC";
        $result = $this->conn->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('reportType', $reportType);
        $this->set('paymentMethod', $paymentMethod);
        $this->set('userId', $userId);
        $this->set('users', $users);
        $this->set('totalSales', $totalSales);
        $this->set('totalAmount', $totalAmount);
        $this->set('totalTax', $totalTax);
        $this->set('totalDiscount', $totalDiscount);
        $this->set('totalSubtotal', $totalSubtotal);

        // Render sales report view
        $this->render('reports/sales');
    }

    /**
     * Product sales report
     */
    public function productSales()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view product sales reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get category filter
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : '';

        // Get product filter
        $productId = isset($_GET['product_id']) ? $_GET['product_id'] : '';

        // Build query
        $sql = "SELECT p.id, p.name, p.barcode, c.name as category_name,
                SUM(si.quantity) as total_quantity,
                SUM(si.subtotal) as total_amount,
                AVG(si.unit_price) as average_price
                FROM sale_items si
                JOIN products p ON si.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                JOIN sales s ON si.sale_id = s.id
                WHERE DATE(s.created_at) BETWEEN ? AND ? AND s.payment_status = 'paid'";

        $params = [$startDate, $endDate];
        $types = "ss";

        // Add category filter
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
            $types .= "i";
        }

        // Add product filter
        if (!empty($productId)) {
            $sql .= " AND p.id = ?";
            $params[] = $productId;
            $types .= "i";
        }

        // Add group by and order by
        $sql .= " GROUP BY p.id ORDER BY total_quantity DESC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Get total summary
        $totalQuantity = 0;
        $totalAmount = 0;

        foreach ($reportData as $row) {
            $totalQuantity += $row['total_quantity'];
            $totalAmount += $row['total_amount'];
        }

        // Get all categories for filter
        $sql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }

        // Get all products for filter
        $sql = "SELECT id, name FROM products WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('categoryId', $categoryId);
        $this->set('productId', $productId);
        $this->set('categories', $categories);
        $this->set('products', $products);
        $this->set('totalQuantity', $totalQuantity);
        $this->set('totalAmount', $totalAmount);

        // Render product sales report view
        $this->render('reports/product_sales');
    }

    /**
     * Expense report
     */
    public function expenses()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view expense reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get report type
        $reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'daily';

        // Get category filter
        $category = isset($_GET['category']) ? $_GET['category'] : '';

        // Build query
        $sql = "SELECT ";
        $groupBy = "";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $sql .= "DATE_FORMAT(created_at, '%Y-%m') as date_label, YEAR(created_at) as year, MONTH(created_at) as month";
                $groupBy = "GROUP BY YEAR(created_at), MONTH(created_at)";
                break;
            case 'yearly':
                $sql .= "YEAR(created_at) as date_label, YEAR(created_at) as year";
                $groupBy = "GROUP BY YEAR(created_at)";
                break;
            case 'category':
                $sql .= "category as date_label";
                $groupBy = "GROUP BY category";
                break;
            case 'daily':
            default:
                $sql .= "DATE(created_at) as date_label, DATE(created_at) as date";
                $groupBy = "GROUP BY DATE(created_at)";
                break;
        }

        $sql .= ", COUNT(*) as total_expenses, SUM(amount) as total_amount
                FROM expenses
                WHERE DATE(created_at) BETWEEN ? AND ?";

        $params = [$startDate, $endDate];
        $types = "ss";

        // Add category filter
        if (!empty($category)) {
            $sql .= " AND category = ?";
            $params[] = $category;
            $types .= "s";
        }

        // Add group by and order by
        $sql .= " $groupBy ORDER BY ";

        // Set order by based on report type
        if ($reportType === 'category') {
            $sql .= "total_amount DESC";
        } else {
            $sql .= "date_label ASC";
        }

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Get total summary
        $totalExpenses = 0;
        $totalAmount = 0;

        foreach ($reportData as $row) {
            $totalExpenses += $row['total_expenses'];
            $totalAmount += $row['total_amount'];
        }

        // Get all expense categories for filter
        $sql = "SELECT DISTINCT category FROM expenses ORDER BY category ASC";
        $result = $this->conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('reportType', $reportType);
        $this->set('category', $category);
        $this->set('categories', $categories);
        $this->set('totalExpenses', $totalExpenses);
        $this->set('totalAmount', $totalAmount);

        // Render expense report view
        $this->render('reports/expenses');
    }

    /**
     * Profit report
     */
    public function profit()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view profit reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get report type
        $reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'daily';

        // Build query for sales
        $salesSql = "SELECT ";
        $groupBy = "";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $salesSql .= "DATE_FORMAT(created_at, '%Y-%m') as date_label";
                $groupBy = "GROUP BY YEAR(created_at), MONTH(created_at)";
                break;
            case 'yearly':
                $salesSql .= "YEAR(created_at) as date_label";
                $groupBy = "GROUP BY YEAR(created_at)";
                break;
            case 'daily':
            default:
                $salesSql .= "DATE(created_at) as date_label";
                $groupBy = "GROUP BY DATE(created_at)";
                break;
        }

        $salesSql .= ", SUM(total_amount) as sales_amount,
                    SUM(tax_amount) as tax_amount,
                    SUM(discount_amount) as discount_amount
                    FROM sales
                    WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status = 'paid'
                    $groupBy";

        // Build query for cost of goods sold
        $cogsSql = "SELECT ";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $cogsSql .= "DATE_FORMAT(s.created_at, '%Y-%m') as date_label";
                $groupBy = "GROUP BY YEAR(s.created_at), MONTH(s.created_at)";
                break;
            case 'yearly':
                $cogsSql .= "YEAR(s.created_at) as date_label";
                $groupBy = "GROUP BY YEAR(s.created_at)";
                break;
            case 'daily':
            default:
                $cogsSql .= "DATE(s.created_at) as date_label";
                $groupBy = "GROUP BY DATE(s.created_at)";
                break;
        }

        $cogsSql .= ", SUM(si.quantity * p.cost_price) as cost_amount
                    FROM sale_items si
                    JOIN products p ON si.product_id = p.id
                    JOIN sales s ON si.sale_id = s.id
                    WHERE DATE(s.created_at) BETWEEN ? AND ? AND s.payment_status = 'paid'
                    $groupBy";

        // Build query for expenses
        $expensesSql = "SELECT ";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $expensesSql .= "DATE_FORMAT(created_at, '%Y-%m') as date_label";
                $groupBy = "GROUP BY YEAR(created_at), MONTH(created_at)";
                break;
            case 'yearly':
                $expensesSql .= "YEAR(created_at) as date_label";
                $groupBy = "GROUP BY YEAR(created_at)";
                break;
            case 'daily':
            default:
                $expensesSql .= "DATE(created_at) as date_label";
                $groupBy = "GROUP BY DATE(created_at)";
                break;
        }

        $expensesSql .= ", SUM(amount) as expense_amount
                        FROM expenses
                        WHERE DATE(created_at) BETWEEN ? AND ?
                        $groupBy";

        // Prepare and execute sales query
        $stmt = $this->conn->prepare($salesSql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $salesResult = $stmt->get_result();

        // Prepare and execute COGS query
        $stmt = $this->conn->prepare($cogsSql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $cogsResult = $stmt->get_result();

        // Prepare and execute expenses query
        $stmt = $this->conn->prepare($expensesSql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $expensesResult = $stmt->get_result();

        // Fetch data and organize by date
        $salesData = [];
        while ($row = $salesResult->fetch_assoc()) {
            $salesData[$row['date_label']] = $row;
        }

        $cogsData = [];
        while ($row = $cogsResult->fetch_assoc()) {
            $cogsData[$row['date_label']] = $row;
        }

        $expensesData = [];
        while ($row = $expensesResult->fetch_assoc()) {
            $expensesData[$row['date_label']] = $row;
        }

        // Combine data for report
        $reportData = [];
        $allDates = array_unique(array_merge(array_keys($salesData), array_keys($cogsData), array_keys($expensesData)));
        sort($allDates);

        foreach ($allDates as $date) {
            $salesAmount = isset($salesData[$date]) ? $salesData[$date]['sales_amount'] : 0;
            $taxAmount = isset($salesData[$date]) ? $salesData[$date]['tax_amount'] : 0;
            $discountAmount = isset($salesData[$date]) ? $salesData[$date]['discount_amount'] : 0;
            $costAmount = isset($cogsData[$date]) ? $cogsData[$date]['cost_amount'] : 0;
            $expenseAmount = isset($expensesData[$date]) ? $expensesData[$date]['expense_amount'] : 0;

            // Calculate gross profit and net profit
            $grossProfit = $salesAmount - $costAmount;
            $netProfit = $grossProfit - $expenseAmount;

            $reportData[] = [
                'date_label' => $date,
                'sales_amount' => $salesAmount,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'cost_amount' => $costAmount,
                'expense_amount' => $expenseAmount,
                'gross_profit' => $grossProfit,
                'net_profit' => $netProfit
            ];
        }

        // Calculate totals
        $totalSales = 0;
        $totalTax = 0;
        $totalDiscount = 0;
        $totalCost = 0;
        $totalExpenses = 0;
        $totalGrossProfit = 0;
        $totalNetProfit = 0;

        foreach ($reportData as $row) {
            $totalSales += $row['sales_amount'];
            $totalTax += $row['tax_amount'];
            $totalDiscount += $row['discount_amount'];
            $totalCost += $row['cost_amount'];
            $totalExpenses += $row['expense_amount'];
            $totalGrossProfit += $row['gross_profit'];
            $totalNetProfit += $row['net_profit'];
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('reportType', $reportType);
        $this->set('totalSales', $totalSales);
        $this->set('totalTax', $totalTax);
        $this->set('totalDiscount', $totalDiscount);
        $this->set('totalCost', $totalCost);
        $this->set('totalExpenses', $totalExpenses);
        $this->set('totalGrossProfit', $totalGrossProfit);
        $this->set('totalNetProfit', $totalNetProfit);

        // Render profit report view
        $this->render('reports/profit');
    }

    /**
     * Inventory report
     */
    public function inventory()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view inventory reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get category filter
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : '';

        // Get stock status filter
        $stockStatus = isset($_GET['stock_status']) ? $_GET['stock_status'] : '';

        // Build query
        $sql = "SELECT p.*, c.name as category_name, 
                (p.quantity * p.cost_price) as inventory_value 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";

        $params = [];
        $types = "";

        // Add category filter
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
            $types .= "i";
        }

        // Add stock status filter
        if (!empty($stockStatus)) {
            switch ($stockStatus) {
                case 'out_of_stock':
                    $sql .= " AND p.quantity <= 0";
                    break;
                case 'low_stock':
                    $sql .= " AND p.quantity > 0 AND p.quantity <= p.alert_quantity";
                    break;
                case 'in_stock':
                    $sql .= " AND p.quantity > p.alert_quantity";
                    break;
            }
        }

        // Add order by
        $sql .= " ORDER BY p.name ASC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Calculate totals
        $totalItems = count($reportData);
        $totalQuantity = 0;
        $totalValue = 0;

        foreach ($reportData as $row) {
            $totalQuantity += $row['quantity'];
            $totalValue += $row['inventory_value'];
        }

        // Get all categories for filter
        $sql = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name ASC";
        $result = $this->conn->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('categoryId', $categoryId);
        $this->set('stockStatus', $stockStatus);
        $this->set('categories', $categories);
        $this->set('totalItems', $totalItems);
        $this->set('totalQuantity', $totalQuantity);
        $this->set('totalValue', $totalValue);

        // Render inventory report view
        $this->render('reports/inventory');
    }

    /**
     * Customer report
     */
    public function customers()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view customer reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01', strtotime('-1 year')); // First day of last year
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Build query
        $sql = "SELECT c.*,
                COUNT(s.id) as total_sales,
                SUM(s.total_amount) as total_amount,
                MAX(s.created_at) as last_purchase_date
                FROM customers c
                LEFT JOIN sales s ON c.id = s.customer_id AND DATE(s.created_at) BETWEEN ? AND ? AND s.payment_status = 'paid'
                GROUP BY c.id
                ORDER BY total_amount DESC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Calculate totals
        $totalCustomers = count($reportData);
        $totalSales = 0;
        $totalAmount = 0;

        foreach ($reportData as $row) {
            $totalSales += $row['total_sales'];
            $totalAmount += $row['total_amount'];
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('totalCustomers', $totalCustomers);
        $this->set('totalSales', $totalSales);
        $this->set('totalAmount', $totalAmount);

        // Render customer report view
        $this->render('reports/customers');
    }

    /**
     * Supplier report
     */
    public function suppliers()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view supplier reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01', strtotime('-1 year')); // First day of last year
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Build query
        $sql = "SELECT s.*,
                COUNT(p.id) as total_purchases,
                SUM(p.total_amount) as total_amount,
                MAX(p.created_at) as last_purchase_date
                FROM suppliers s
                LEFT JOIN purchases p ON s.id = p.supplier_id AND DATE(p.created_at) BETWEEN ? AND ?
                GROUP BY s.id
                ORDER BY total_amount DESC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Calculate totals
        $totalSuppliers = count($reportData);
        $totalPurchases = 0;
        $totalAmount = 0;

        foreach ($reportData as $row) {
            $totalPurchases += $row['total_purchases'];
            $totalAmount += $row['total_amount'];
        }

        // Set view data
        $this->set('reportData', $reportData);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('totalSuppliers', $totalSuppliers);
        $this->set('totalPurchases', $totalPurchases);
        $this->set('totalAmount', $totalAmount);

        // Render supplier report view
        $this->render('reports/suppliers');
    }

    /**
     * Export sales report to CSV
     */
    public function exportSales()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to export sales reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get report type
        $reportType = isset($_GET['report_type']) ? $_GET['report_type'] : 'daily';

        // Get payment method filter
        $paymentMethod = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

        // Get user filter
        $userId = isset($_GET['user_id']) ? $_GET['user_id'] : '';

        // Build query
        $sql = "SELECT ";
        $groupBy = "";

        // Set date format based on report type
        switch ($reportType) {
            case 'monthly':
                $sql .= "DATE_FORMAT(created_at, '%Y-%m') as date_label";
                $groupBy = "GROUP BY YEAR(created_at), MONTH(created_at)";
                break;
            case 'yearly':
                $sql .= "YEAR(created_at) as date_label";
                $groupBy = "GROUP BY YEAR(created_at)";
                break;
            case 'daily':
            default:
                $sql .= "DATE(created_at) as date_label";
                $groupBy = "GROUP BY DATE(created_at)";
                break;
        }

        $sql .= ", COUNT(*) as total_sales, SUM(total_amount) as total_amount, SUM(tax_amount) as total_tax,
                SUM(discount_amount) as total_discount, SUM(total_amount - tax_amount - discount_amount) as subtotal
                FROM sales
                WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status = 'paid'";

        $params = [$startDate, $endDate];
        $types = "ss";

        // Add payment method filter
        if (!empty($paymentMethod)) {
            $sql .= " AND payment_method = ?";
            $params[] = $paymentMethod;
            $types .= "s";
        }

        // Add user filter
        if (!empty($userId)) {
            $sql .= " AND user_id = ?";
            $params[] = $userId;
            $types .= "i";
        }

        // Add group by and order by
        $sql .= " $groupBy ORDER BY date_label ASC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sales_report_' . date('Y-m-d') . '.csv"');

        // Create CSV file
        $output = fopen('php://output', 'w');

        // Add CSV headers
        fputcsv($output, ['Date', 'Total Sales', 'Subtotal', 'Tax', 'Discount', 'Total Amount']);

        // Add CSV data
        foreach ($reportData as $row) {
            fputcsv($output, [
                $row['date_label'],
                $row['total_sales'],
                formatCurrency($row['subtotal']),
                formatCurrency($row['total_tax']),
                formatCurrency($row['total_discount']),
                formatCurrency($row['total_amount'])
            ]);
        }

        // Close CSV file
        fclose($output);
        exit;
    }

    /**
     * Export product sales report to CSV
     */
    public function exportProductSales()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to export product sales reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get date range
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t'); // Last day of current month

        // Get category filter
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : '';

        // Get product filter
        $productId = isset($_GET['product_id']) ? $_GET['product_id'] : '';

        // Build query
        $sql = "SELECT p.id, p.name, p.barcode, c.name as category_name,
                SUM(si.quantity) as total_quantity,
                SUM(si.subtotal) as total_amount,
                AVG(si.unit_price) as average_price
                FROM sale_items si
                JOIN products p ON si.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                JOIN sales s ON si.sale_id = s.id
                WHERE DATE(s.created_at) BETWEEN ? AND ? AND s.payment_status = 'paid'";

        $params = [$startDate, $endDate];
        $types = "ss";

        // Add category filter
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
            $types .= "i";
        }

        // Add product filter
        if (!empty($productId)) {
            $sql .= " AND p.id = ?";
            $params[] = $productId;
            $types .= "i";
        }

        // Add group by and order by
        $sql .= " GROUP BY p.id ORDER BY total_quantity DESC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="product_sales_report_' . date('Y-m-d') . '.csv"');

        // Create CSV file
        $output = fopen('php://output', 'w');

        // Add CSV headers
        fputcsv($output, ['Product ID', 'Product Name', 'Barcode', 'Category', 'Quantity Sold', 'Average Price', 'Total Amount']);

        // Add CSV data
        foreach ($reportData as $row) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['barcode'],
                $row['category_name'],
                $row['total_quantity'],
                formatCurrency($row['average_price']),
                formatCurrency($row['total_amount'])
            ]);
        }

        // Close CSV file
        fclose($output);
        exit;
    }

    /**
     * Export inventory report to CSV
     */
    public function exportInventory()
    {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to export inventory reports.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get category filter
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : '';

        // Get stock status filter
        $stockStatus = isset($_GET['stock_status']) ? $_GET['stock_status'] : '';

        // Build query
        $sql = "SELECT p.*, c.name as category_name, 
                (p.quantity * p.cost_price) as inventory_value 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE 1=1";

        $params = [];
        $types = "";

        // Add category filter
        if (!empty($categoryId)) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
            $types .= "i";
        }

        // Add stock status filter
        if (!empty($stockStatus)) {
            switch ($stockStatus) {
                case 'out_of_stock':
                    $sql .= " AND p.quantity <= 0";
                    break;
                case 'low_stock':
                    $sql .= " AND p.quantity > 0 AND p.quantity <= p.alert_quantity";
                    break;
                case 'in_stock':
                    $sql .= " AND p.quantity > p.alert_quantity";
                    break;
            }
        }

        // Add order by
        $sql .= " ORDER BY p.name ASC";

        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        // Fetch report data
        $reportData = [];
        while ($row = $result->fetch_assoc()) {
            $reportData[] = $row;
        }

        // Set CSV headers
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="inventory_report_' . date('Y-m-d') . '.csv"');

        // Create CSV file
        $output = fopen('php://output', 'w');

        // Add CSV headers
        fputcsv($output, ['Product ID', 'Product Name', 'Barcode', 'Category', 'Cost Price', 'Selling Price', 'Quantity', 'Alert Quantity', 'Inventory Value', 'Status']);

        // Add CSV data
        foreach ($reportData as $row) {
            fputcsv($output, [
                $row['id'],
                $row['name'],
                $row['barcode'],
                $row['category_name'],
                formatCurrency($row['cost_price']),
                formatCurrency($row['selling_price']),
                $row['quantity'],
                $row['alert_quantity'],
                formatCurrency($row['inventory_value']),
                $row['status']
            ]);
        }

        // Close CSV file
        fclose($output);
        exit;
    }
}
?>