<?php
// Categories controller

require_once __DIR__ . '/base_controller.php';

class CategoriesController extends BaseController {
    /**
     * Index action - list all categories
     */
    public function index() {
        // Get current page
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        
        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        // Get status filter
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        
        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;
        
        // Build query
        $sql = "SELECT * FROM categories WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM categories WHERE 1=1";
        $params = [];
        $types = "";
        
        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $countSql .= " AND (name LIKE ? OR description LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "ss";
        }
        
        // Add status condition
        if (!empty($status)) {
            $sql .= " AND status = ?";
            $countSql .= " AND status = ?";
            $params[] = $status;
            $types .= "s";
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
        
        // Fetch categories
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        
        // Set view data
        $this->set('categories', $categories);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('status', $status);
        
        // Render categories index view
        $this->render('categories/index');
    }
    
    /**
     * View action - view a single category
     */
    public function view($id = null) {
        if (!$id) {
            $this->setFlashMessage('Category ID is required.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        // Get category
        $sql = "SELECT * FROM categories WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Category not found.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        $category = $result->fetch_assoc();
        
        // Get products in this category
        $sql = "SELECT * FROM products WHERE category_id = ? ORDER BY name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        
        // Set view data
        $this->set('category', $category);
        $this->set('products', $products);
        
        // Render category view
        $this->render('categories/view');
    }
    
    /**
     * Create action - create a new category
     */
    public function create() {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to create categories.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $description = $this->getPost('description');
            $status = $this->getPost('status');
            
            // Validate form data
            $errors = $this->validateRequired(['name'], $_POST);
            
            // Check if category name already exists
            $sql = "SELECT id FROM categories WHERE name = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['name'] = 'Category name already exists';
            }
            
            if (empty($errors)) {
                // Insert category into database
                $sql = "INSERT INTO categories (name, description, status) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sss", $name, $description, $status);
                
                if ($stmt->execute()) {
                    // Category created successfully
                    $this->setFlashMessage('Category created successfully.', 'success');
                    $this->redirect(BASE_URL . '/categories');
                } else {
                    // Category creation failed
                    $this->setFlashMessage('Category creation failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'description' => $description,
                'status' => $status
            ]);
        }
        
        // Render category create view
        $this->render('categories/create');
    }
    
    /**
     * Edit action - edit an existing category
     */
    public function edit($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to edit categories.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        if (!$id) {
            $this->setFlashMessage('Category ID is required.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        // Get category
        $sql = "SELECT * FROM categories WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Category not found.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        $category = $result->fetch_assoc();
        
        // Set view data
        $this->set('category', $category);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $name = $this->getPost('name');
            $description = $this->getPost('description');
            $status = $this->getPost('status');
            
            // Validate form data
            $errors = $this->validateRequired(['name'], $_POST);
            
            // Check if category name already exists (for another category)
            if ($name !== $category['name']) {
                $sql = "SELECT id FROM categories WHERE name = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $name, $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['name'] = 'Category name already exists';
                }
            }
            
            if (empty($errors)) {
                // Update category in database
                $sql = "UPDATE categories SET name = ?, description = ?, status = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("sssi", $name, $description, $status, $id);
                
                if ($stmt->execute()) {
                    // Category updated successfully
                    $this->setFlashMessage('Category updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/categories');
                } else {
                    // Category update failed
                    $this->setFlashMessage('Category update failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'name' => $name,
                'description' => $description,
                'status' => $status
            ]);
        } else {
            // Pre-fill form with category data
            $this->set('form_data', $category);
        }
        
        // Render category edit view
        $this->render('categories/edit');
    }
    
    /**
     * Delete action - delete a category
     */
    public function delete($id = null) {
        // Check if user has permission
        if (!hasRole(['admin', 'manager'])) {
            $this->setFlashMessage('You do not have permission to delete categories.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        if (!$id) {
            $this->setFlashMessage('Category ID is required.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        // Check if category has products
        $sql = "SELECT COUNT(*) as total FROM products WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $productCount = $result->fetch_assoc()['total'];
        
        if ($productCount > 0) {
            $this->setFlashMessage('Cannot delete category because it has products. Please delete or move the products first.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
        
        // Delete category
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $this->setFlashMessage('Category deleted successfully.', 'success');
            $this->redirect(BASE_URL . '/categories');
        } else {
            $this->setFlashMessage('Failed to delete category. Please try again.', 'danger');
            $this->redirect(BASE_URL . '/categories');
        }
    }
}
?>