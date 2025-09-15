<?php
// Expenses controller

require_once __DIR__ . '/base_controller.php';

class ExpensesController extends BaseController {
    /**
     * Index action - list all expenses
     */
    public function index() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view expenses.', 'danger');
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
        
        // Get category filter
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        
        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;
        
        // Build query
        $sql = "SELECT e.*, u.full_name as user_name 
                FROM expenses e 
                LEFT JOIN users u ON e.user_id = u.id 
                WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM expenses e WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (e.description LIKE ? OR e.reference LIKE ? OR u.full_name LIKE ?)";
            $countSql .= " AND (e.description LIKE ? OR e.reference LIKE ? OR e.user_id IN (SELECT id FROM users WHERE full_name LIKE ?))";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }
        
        // Add date range condition
        if (!empty($startDate)) {
            $sql .= " AND DATE(e.date) >= ?";
            $countSql .= " AND DATE(e.date) >= ?";
            $params[] = $startDate;
            $types .= "s";
        }
        
        if (!empty($endDate)) {
            $sql .= " AND DATE(e.date) <= ?";
            $countSql .= " AND DATE(e.date) <= ?";
            $params[] = $endDate;
            $types .= "s";
        }
        
        // Add category condition
        if (!empty($category)) {
            $sql .= " AND e.category = ?";
            $countSql .= " AND e.category = ?";
            $params[] = $category;
            $types .= "s";
        }
        
        // Add order by
        $sql .= " ORDER BY e.date DESC, e.id DESC";
        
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
        
        // Fetch expenses
        $expenses = [];
        while ($row = $result->fetch_assoc()) {
            $expenses[] = $row;
        }
        
        // Get expense categories
        $categories = $this->getExpenseCategories();
        
        // Set view data
        $this->set('expenses', $expenses);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('category', $category);
        $this->set('categories', $categories);
        
        // Render expenses index view
        $this->render('expenses/index');
    }
    
    /**
     * View action - view a single expense
     */
    public function view($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view expenses.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Expense ID is required.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        // Get expense
        $sql = "SELECT e.*, u.full_name as user_name 
                FROM expenses e 
                LEFT JOIN users u ON e.user_id = u.id 
                WHERE e.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Expense not found.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        $expense = $result->fetch_assoc();
        
        // Set view data
        $this->set('expense', $expense);
        
        // Render expense view
        $this->render('expenses/view');
    }
    
    /**
     * Create action - create a new expense
     */
    public function create() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to create expenses.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        // Get expense categories
        $categories = $this->getExpenseCategories();
        
        // Set view data
        $this->set('categories', $categories);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $date = $this->getPost('date');
            $reference = $this->getPost('reference');
            $category = $this->getPost('category');
            $amount = $this->getPost('amount');
            $description = $this->getPost('description');
            $note = $this->getPost('note');
            
            // Validate form data
            $errors = [];
            
            if (empty($date)) {
                $errors['date'] = 'Date is required';
            }
            
            if (empty($category)) {
                $errors['category'] = 'Category is required';
            }
            
            if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
                $errors['amount'] = 'Amount must be a positive number';
            }
            
            if (empty($description)) {
                $errors['description'] = 'Description is required';
            }
            
            if (empty($errors)) {
                // Insert expense into database
                $sql = "INSERT INTO expenses (date, reference, category, amount, description, note, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $userId = getCurrentUserId();
                $stmt->bind_param("sssdssi", $date, $reference, $category, $amount, $description, $note, $userId);
                
                if ($stmt->execute()) {
                    // Expense created successfully
                    $this->setFlashMessage('Expense created successfully.', 'success');
                    $this->redirect(BASE_URL . '/expenses');
                } else {
                    // Expense creation failed
                    $this->setFlashMessage('Expense creation failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'date' => $date,
                'reference' => $reference,
                'category' => $category,
                'amount' => $amount,
                'description' => $description,
                'note' => $note
            ]);
        } else {
            // Set default values
            $this->set('form_data', [
                'date' => date('Y-m-d'),
                'reference' => '',
                'category' => '',
                'amount' => '',
                'description' => '',
                'note' => ''
            ]);
        }
        
        // Render expense create view
        $this->render('expenses/create');
    }
    
    /**
     * Edit action - edit an existing expense
     */
    public function edit($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit expenses.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Expense ID is required.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        // Get expense
        $sql = "SELECT * FROM expenses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Expense not found.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        $expense = $result->fetch_assoc();
        
        // Get expense categories
        $categories = $this->getExpenseCategories();
        
        // Set view data
        $this->set('expense', $expense);
        $this->set('categories', $categories);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $date = $this->getPost('date');
            $reference = $this->getPost('reference');
            $category = $this->getPost('category');
            $amount = $this->getPost('amount');
            $description = $this->getPost('description');
            $note = $this->getPost('note');
            
            // Validate form data
            $errors = [];
            
            if (empty($date)) {
                $errors['date'] = 'Date is required';
            }
            
            if (empty($category)) {
                $errors['category'] = 'Category is required';
            }
            
            if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
                $errors['amount'] = 'Amount must be a positive number';
            }
            
            if (empty($description)) {
                $errors['description'] = 'Description is required';
            }
            
            if (empty($errors)) {
                // Update expense in database
                $sql = "UPDATE expenses SET date = ?, reference = ?, category = ?, amount = ?, description = ?, note = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sssdssi", $date, $reference, $category, $amount, $description, $note, $id);
                
                if ($stmt->execute()) {
                    // Expense updated successfully
                    $this->setFlashMessage('Expense updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/expenses');
                } else {
                    // Expense update failed
                    $this->setFlashMessage('Expense update failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'date' => $date,
                'reference' => $reference,
                'category' => $category,
                'amount' => $amount,
                'description' => $description,
                'note' => $note
            ]);
        } else {
            // Pre-fill form with expense data
            $this->set('form_data', [
                'date' => $expense['date'],
                'reference' => $expense['reference'],
                'category' => $expense['category'],
                'amount' => $expense['amount'],
                'description' => $expense['description'],
                'note' => $expense['note']
            ]);
        }
        
        // Render expense edit view
        $this->render('expenses/edit');
    }
    
    /**
     * Delete action - delete an expense
     */
    public function delete($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete expenses.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        if (!$id) {
            $this->setFlashMessage('Expense ID is required.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        // Get expense
        $sql = "SELECT * FROM expenses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Expense not found.', 'danger');
            $this->redirect(BASE_URL . '/expenses');
        }
        
        // Delete expense
        $sql = "DELETE FROM expenses WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            // Expense deleted successfully
            $this->setFlashMessage('Expense deleted successfully.', 'success');
        } else {
            // Expense deletion failed
            $this->setFlashMessage('Expense deletion failed. Please try again.', 'danger');
        }
        
        $this->redirect(BASE_URL . '/expenses');
    }
    
    /**
     * Get expense categories
     */
    private function getExpenseCategories() {
        return [
            'rent' => 'Rent',
            'utilities' => 'Utilities',
            'salaries' => 'Salaries',
            'maintenance' => 'Maintenance',
            'office_supplies' => 'Office Supplies',
            'transportation' => 'Transportation',
            'marketing' => 'Marketing',
            'insurance' => 'Insurance',
            'taxes' => 'Taxes',
            'other' => 'Other'
        ];
    }
    
    /**
     * Export expenses to CSV
     */
    public function export() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to export expenses.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        // Get date range filter
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';
        
        // Get category filter
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        
        // Build query
        $sql = "SELECT e.*, u.full_name as user_name 
                FROM expenses e 
                LEFT JOIN users u ON e.user_id = u.id 
                WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add date range condition
        if (!empty($startDate)) {
            $sql .= " AND DATE(e.date) >= ?";
            $params[] = $startDate;
            $types .= "s";
        }
        
        if (!empty($endDate)) {
            $sql .= " AND DATE(e.date) <= ?";
            $params[] = $endDate;
            $types .= "s";
        }
        
        // Add category condition
        if (!empty($category)) {
            $sql .= " AND e.category = ?";
            $params[] = $category;
            $types .= "s";
        }
        
        // Add order by
        $sql .= " ORDER BY e.date DESC, e.id DESC";
        
        // Prepare and execute query
        $stmt = $this->conn->prepare($sql);
        if (!empty($types)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Fetch expenses
        $expenses = [];
        while ($row = $result->fetch_assoc()) {
            $expenses[] = $row;
        }
        
        // Get expense categories
        $categories = $this->getExpenseCategories();
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="expenses-' . date('Y-m-d') . '.csv"');
        
        // Create a file pointer connected to the output stream
        $output = fopen('php://output', 'w');
        
        // Set column headers
        fputcsv($output, ['ID', 'Date', 'Reference', 'Category', 'Amount', 'Description', 'Note', 'Created By', 'Created At']);
        
        // Output each row of the data
        foreach ($expenses as $expense) {
            $categoryName = isset($categories[$expense['category']]) ? $categories[$expense['category']] : $expense['category'];
            
            fputcsv($output, [
                $expense['id'],
                $expense['date'],
                $expense['reference'],
                $categoryName,
                $expense['amount'],
                $expense['description'],
                $expense['note'],
                $expense['user_name'],
                $expense['created_at']
            ]);
        }
        
        // Close the file pointer
        fclose($output);
        exit;
    }
    
    /**
     * Report action - generate expense report
     */
    public function report() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to view expense reports.', 'danger');
            $this->redirect(BASE_URL);
        }
        
        // Get date range filter
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
        
        // Get expense categories
        $categories = $this->getExpenseCategories();
        
        // Get expenses by category
        $sql = "SELECT category, SUM(amount) as total 
                FROM expenses 
                WHERE DATE(date) BETWEEN ? AND ? 
                GROUP BY category 
                ORDER BY total DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $expensesByCategory = [];
        $totalExpenses = 0;
        
        while ($row = $result->fetch_assoc()) {
            $categoryName = isset($categories[$row['category']]) ? $categories[$row['category']] : $row['category'];
            $expensesByCategory[] = [
                'category' => $categoryName,
                'total' => $row['total']
            ];
            $totalExpenses += $row['total'];
        }
        
        // Get expenses by date
        $sql = "SELECT DATE(date) as date, SUM(amount) as total 
                FROM expenses 
                WHERE DATE(date) BETWEEN ? AND ? 
                GROUP BY DATE(date) 
                ORDER BY date ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $expensesByDate = [];
        
        while ($row = $result->fetch_assoc()) {
            $expensesByDate[] = [
                'date' => $row['date'],
                'total' => $row['total']
            ];
        }
        
        // Set view data
        $this->set('startDate', $startDate);
        $this->set('endDate', $endDate);
        $this->set('expensesByCategory', $expensesByCategory);
        $this->set('expensesByDate', $expensesByDate);
        $this->set('totalExpenses', $totalExpenses);
        
        // Render expense report view
        $this->render('expenses/report');
    }
}
?>