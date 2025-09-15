<?php
// Users controller

require_once __DIR__ . '/base_controller.php';

class UsersController extends BaseController
{
    /**
     * Index action - list all users
     */
    public function index()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to manage users.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Get current page
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $page = max(1, $page);

        // Get search query
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        // Get role filter
        $role = isset($_GET['role']) ? $_GET['role'] : '';

        // Get status filter
        $status = isset($_GET['status']) ? $_GET['status'] : '';

        // Calculate offset
        $limit = PAGINATION_LIMIT;
        $offset = ($page - 1) * $limit;

        // Build query
        $sql = "SELECT * FROM users WHERE 1=1";
        $countSql = "SELECT COUNT(*) as total FROM users WHERE 1=1";
        $params = [];
        $types = "";

        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (full_name LIKE ? OR email LIKE ? OR username LIKE ?)";
            $countSql .= " AND (full_name LIKE ? OR email LIKE ? OR username LIKE ?)";
            $searchParam = "%$search%";
            $params[] = $searchParam;
            $params[] = $searchParam;
            $params[] = $searchParam;
            $types .= "sss";
        }

        // Add role condition
        if (!empty($role)) {
            $sql .= " AND role = ?";
            $countSql .= " AND role = ?";
            $params[] = $role;
            $types .= "s";
        }

        // Add status condition
        if (!empty($status)) {
            $sql .= " AND status = ?";
            $countSql .= " AND status = ?";
            $params[] = $status;
            $types .= "s";
        }

        // Add order by
        $sql .= " ORDER BY id ASC";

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

        // Fetch users
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        // Set view data
        $this->set('users', $users);
        $this->set('totalItems', $totalItems);
        $this->set('currentPage', $page);
        $this->set('totalPages', ceil($totalItems / $limit));
        $this->set('search', $search);
        $this->set('role', $role);
        $this->set('status', $status);

        // Render users index view
        $this->render('users/index');
    }

    /**
     * View action - view a single user
     */
    public function view($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to view users.', 'danger');
            $this->redirect(BASE_URL);
        }

        if (!$id) {
            $this->setFlashMessage('User ID is required.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        // Get user
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('User not found.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        $user = $result->fetch_assoc();

        // Get user activity
        $sql = "SELECT s.id, s.invoice_number, s.total_amount, s.created_at
                FROM sales s
                WHERE s.user_id = ?
                ORDER BY s.created_at DESC
                LIMIT 10";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $sales = [];
        while ($row = $result->fetch_assoc()) {
            $sales[] = $row;
        }

        // Set view data
        $this->set('user', $user);
        $this->set('sales', $sales);

        // Render user view
        $this->render('users/view');
    }

    /**
     * Create action - create a new user
     */
    public function create()
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to create users.', 'danger');
            $this->redirect(BASE_URL);
        }

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $fullName = $this->getPost('full_name');
            $email = $this->getPost('email');
            $username = $this->getPost('username');
            $password = $this->getPost('password');
            $confirmPassword = $this->getPost('confirm_password');
            $role = $this->getPost('role');
            $status = $this->getPost('status');

            // Validate form data
            $errors = [];

            if (empty($fullName)) {
                $errors['full_name'] = 'Full name is required';
            }

            if (empty($email)) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            } else {
                // Check if email already exists
                $sql = "SELECT * FROM users WHERE email = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }

            if (empty($username)) {
                $errors['username'] = 'Username is required';
            } elseif (strlen($username) < 3) {
                $errors['username'] = 'Username must be at least 3 characters';
            } else {
                // Check if username already exists
                $sql = "SELECT * FROM users WHERE username = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['username'] = 'Username already exists';
                }
            }

            if (empty($password)) {
                $errors['password'] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors['password'] = 'Password must be at least 6 characters';
            }

            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }

            if (empty($role) || !in_array($role, ['admin', 'manager', 'cashier'])) {
                $errors['role'] = 'Invalid role';
            }

            if (empty($status) || !in_array($status, ['active', 'inactive'])) {
                $errors['status'] = 'Invalid status';
            }

            if (empty($errors)) {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insert user into database
                $sql = "INSERT INTO users (full_name, email, username, password, role, status) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssssss", $fullName, $email, $username, $hashedPassword, $role, $status);

                if ($stmt->execute()) {
                    // User created successfully
                    $this->setFlashMessage('User created successfully.', 'success');
                    $this->redirect(BASE_URL . '/users');
                } else {
                    // User creation failed
                    $this->setFlashMessage('User creation failed. Please try again.', 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'full_name' => $fullName,
                'email' => $email,
                'username' => $username,
                'role' => $role,
                'status' => $status
            ]);
        } else {
            // Set default values
            $this->set('form_data', [
                'full_name' => '',
                'email' => '',
                'username' => '',
                'role' => 'cashier',
                'status' => 'active'
            ]);
        }

        // Render user create view
        $this->render('users/create');
    }

    /**
     * Edit action - edit an existing user
     */
    public function edit($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to edit users.', 'danger');
            $this->redirect(BASE_URL);
        }

        if (!$id) {
            $this->setFlashMessage('User ID is required.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        // Get user
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('User not found.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        $user = $result->fetch_assoc();

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $fullName = $this->getPost('full_name');
            $email = $this->getPost('email');
            $username = $this->getPost('username');
            $password = $this->getPost('password');
            $confirmPassword = $this->getPost('confirm_password');
            $role = $this->getPost('role');
            $status = $this->getPost('status');

            // Validate form data
            $errors = [];

            if (empty($fullName)) {
                $errors['full_name'] = 'Full name is required';
            }

            if (empty($email)) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            } else {
                // Check if email already exists
                $sql = "SELECT * FROM users WHERE email = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $email, $id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }

            if (empty($username)) {
                $errors['username'] = 'Username is required';
            } elseif (strlen($username) < 3) {
                $errors['username'] = 'Username must be at least 3 characters';
            } else {
                // Check if username already exists
                $sql = "SELECT * FROM users WHERE username = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $username, $id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['username'] = 'Username already exists';
                }
            }

            if (!empty($password) && strlen($password) < 6) {
                $errors['password'] = 'Password must be at least 6 characters';
            }

            if (!empty($password) && $password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }

            if (empty($role) || !in_array($role, ['admin', 'manager', 'cashier'])) {
                $errors['role'] = 'Invalid role';
            }

            if (empty($status) || !in_array($status, ['active', 'inactive'])) {
                $errors['status'] = 'Invalid status';
            }

            if (empty($errors)) {
                // Update user in database
                if (!empty($password)) {
                    // Hash password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    // Update user with new password
                    $sql = "UPDATE users SET full_name = ?, email = ?, username = ?, password = ?, role = ?, status = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("ssssssi", $fullName, $email, $username, $hashedPassword, $role, $status, $id);
                } else {
                    // Update user without changing password
                    $sql = "UPDATE users SET full_name = ?, email = ?, username = ?, role = ?, status = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("sssssi", $fullName, $email, $username, $role, $status, $id);
                }

                if ($stmt->execute()) {
                    // User updated successfully
                    $this->setFlashMessage('User updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/users');
                } else {
                    // User update failed
                    $this->setFlashMessage('User update failed. Please try again.', 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'full_name' => $fullName,
                'email' => $email,
                'username' => $username,
                'role' => $role,
                'status' => $status
            ]);
        } else {
            // Pre-fill form with user data
            $this->set('form_data', [
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'username' => $user['username'],
                'role' => $user['role'],
                'status' => $user['status']
            ]);
        }

        // Set user data
        $this->set('user', $user);

        // Render user edit view
        $this->render('users/edit');
    }

    /**
     * Delete action - delete a user
     */
    public function delete($id = null)
    {
        // Check if user has permission
        if (!hasRole(['admin'])) {
            $this->setFlashMessage('You do not have permission to delete users.', 'danger');
            $this->redirect(BASE_URL);
        }

        if (!$id) {
            $this->setFlashMessage('User ID is required.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        // Get user
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('User not found.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        $user = $result->fetch_assoc();

        // Check if user is the current user
        if ($user['id'] == getCurrentUserId()) {
            $this->setFlashMessage('You cannot delete your own account.', 'danger');
            $this->redirect(BASE_URL . '/users');
        }

        // Check if user has sales
        $sql = "SELECT COUNT(*) as count FROM sales WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $salesCount = $result->fetch_assoc()['count'];

        if ($salesCount > 0) {
            // User has sales, set status to inactive instead of deleting
            $sql = "UPDATE users SET status = 'inactive' WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $this->setFlashMessage('User has sales records and cannot be deleted. User has been deactivated instead.', 'warning');
            } else {
                $this->setFlashMessage('Failed to deactivate user. Please try again.', 'danger');
            }
        } else {
            // User has no sales, delete user
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $this->setFlashMessage('User deleted successfully.', 'success');
            } else {
                $this->setFlashMessage('User deletion failed. Please try again.', 'danger');
            }
        }

        $this->redirect(BASE_URL . '/users');
    }

    /**
     * Profile action - view and edit current user's profile
     */
    public function profile()
    {
        // Get current user
        $id = getCurrentUserId();

        // Get user
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $this->setFlashMessage('User not found.', 'danger');
            $this->redirect(BASE_URL);
        }

        $user = $result->fetch_assoc();

        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $fullName = $this->getPost('full_name');
            $email = $this->getPost('email');
            $username = $this->getPost('username');
            $currentPassword = $this->getPost('current_password');
            $newPassword = $this->getPost('new_password');
            $confirmPassword = $this->getPost('confirm_password');

            // Validate form data
            $errors = [];

            if (empty($fullName)) {
                $errors['full_name'] = 'Full name is required';
            }

            if (empty($email)) {
                $errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Invalid email format';
            } else {
                // Check if email already exists
                $sql = "SELECT * FROM users WHERE email = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $email, $id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }

            if (empty($username)) {
                $errors['username'] = 'Username is required';
            } elseif (strlen($username) < 3) {
                $errors['username'] = 'Username must be at least 3 characters';
            } else {
                // Check if username already exists
                $sql = "SELECT * FROM users WHERE username = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $username, $id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $errors['username'] = 'Username already exists';
                }
            }

            // Check if user wants to change password
            if (!empty($currentPassword) || !empty($newPassword) || !empty($confirmPassword)) {
                if (empty($currentPassword)) {
                    $errors['current_password'] = 'Current password is required';
                } elseif (!password_verify($currentPassword, $user['password'])) {
                    $errors['current_password'] = 'Current password is incorrect';
                }

                if (empty($newPassword)) {
                    $errors['new_password'] = 'New password is required';
                } elseif (strlen($newPassword) < 6) {
                    $errors['new_password'] = 'New password must be at least 6 characters';
                }

                if ($newPassword !== $confirmPassword) {
                    $errors['confirm_password'] = 'Passwords do not match';
                }
            }

            if (empty($errors)) {
                // Update user in database
                if (!empty($newPassword)) {
                    // Hash password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update user with new password
                    $sql = "UPDATE users SET full_name = ?, email = ?, username = ?, password = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("ssssi", $fullName, $email, $username, $hashedPassword, $id);
                } else {
                    // Update user without changing password
                    $sql = "UPDATE users SET full_name = ?, email = ?, username = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("sssi", $fullName, $email, $username, $id);
                }

                if ($stmt->execute()) {
                    // User updated successfully
                    $this->setFlashMessage('Profile updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/users/profile');
                } else {
                    // User update failed
                    $this->setFlashMessage('Profile update failed. Please try again.', 'danger');
                }
            }

            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'full_name' => $fullName,
                'email' => $email,
                'username' => $username
            ]);
        } else {
            // Pre-fill form with user data
            $this->set('form_data', [
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'username' => $user['username']
            ]);
        }

        // Set user data
        $this->set('user', $user);

        // Render user profile view
        $this->render('users/profile');
    }
}
?>