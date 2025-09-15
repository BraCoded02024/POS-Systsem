<?php
// Authentication controller

require_once __DIR__ . '/base_controller.php';

class AuthController extends BaseController {
    /**
     * Login action
     */
    public function login() {
        // Check if user is already logged in
        if (isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $username = $this->getPost('username');
            $password = $this->getPost('password');
            $rememberMe = $this->getPost('remember_me');
            
            // Validate form data
            $errors = $this->validateRequired(['username', 'password'], $_POST);
            
            if (empty($errors)) {
                // Check if user exists
                $sql = "SELECT * FROM users WHERE username = ? AND status = 'active'";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        // Set session variables
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['user_role'] = $user['role'];
                        
                        // Update last login time
                        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                        $stmt = $this->conn->prepare($sql);
                        $stmt->bind_param("i", $user['id']);
                        $stmt->execute();
                        
                        // Set remember me cookie if checked
                        if ($rememberMe) {
                            $token = generateRandomString(32);
                            $expiry = time() + (30 * 24 * 60 * 60); // 30 days
                            
                            // Store token in database
                            $sql = "INSERT INTO user_tokens (user_id, token, expiry) VALUES (?, ?, ?)";
                            $stmt = $this->conn->prepare($sql);
                            $expiryDate = date('Y-m-d H:i:s', $expiry);
                            $stmt->bind_param("iss", $user['id'], $token, $expiryDate);
                            $stmt->execute();
                            
                            // Set cookie
                            setcookie('remember_token', $token, $expiry, '/', '', false, true);
                        }
                        
                        // Redirect to dashboard
                        $this->setFlashMessage('Login successful. Welcome back!', 'success');
                        $this->redirect(BASE_URL . '/dashboard');
                    } else {
                        $errors['password'] = 'Invalid password';
                    }
                } else {
                    $errors['username'] = 'User not found or inactive';
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('username', $username);
        }
        
        // Render login view
        $this->render('auth/login');
    }
    
    /**
     * Logout action
     */
    public function logout() {
        // Clear remember me cookie if exists
        if (isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            
            // Delete token from database
            $sql = "DELETE FROM user_tokens WHERE token = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $token);
            $stmt->execute();
            
            // Clear cookie
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        // Redirect to login page
        $this->redirect(BASE_URL . '/auth/login');
    }
    
    /**
     * Register action
     */
    public function register() {
        // Check if user is already logged in
        if (isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        // Check if registration is allowed
        $allowRegistration = getSetting('allow_registration', '0');
        if ($allowRegistration !== '1') {
            $this->setFlashMessage('Registration is currently disabled.', 'danger');
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $username = $this->getPost('username');
            $email = $this->getPost('email');
            $password = $this->getPost('password');
            $confirmPassword = $this->getPost('confirm_password');
            $fullName = $this->getPost('full_name');
            
            // Validate form data
            $errors = $this->validateRequired(['username', 'email', 'password', 'confirm_password', 'full_name'], $_POST);
            
            // Validate email
            if (empty($errors['email']) && !$this->validateEmail($email)) {
                $errors['email'] = 'Invalid email address';
            }
            
            // Validate password match
            if (empty($errors['password']) && empty($errors['confirm_password']) && $password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }
            
            // Check if username already exists
            if (empty($errors['username'])) {
                $sql = "SELECT id FROM users WHERE username = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['username'] = 'Username already exists';
                }
            }
            
            // Check if email already exists
            if (empty($errors['email'])) {
                $sql = "SELECT id FROM users WHERE email = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }
            
            if (empty($errors)) {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user into database
                $sql = "INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'cashier')";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("ssss", $username, $hashedPassword, $email, $fullName);
                
                if ($stmt->execute()) {
                    // Registration successful
                    $this->setFlashMessage('Registration successful. You can now login.', 'success');
                    $this->redirect(BASE_URL . '/auth/login');
                } else {
                    // Registration failed
                    $this->setFlashMessage('Registration failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('username', $username);
            $this->set('email', $email);
            $this->set('full_name', $fullName);
        }
        
        // Render register view
        $this->render('auth/register');
    }
    
    /**
     * Forgot password action
     */
    public function forgot_password() {
        // Check if user is already logged in
        if (isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $email = $this->getPost('email');
            
            // Validate form data
            $errors = $this->validateRequired(['email'], $_POST);
            
            // Validate email
            if (empty($errors['email']) && !$this->validateEmail($email)) {
                $errors['email'] = 'Invalid email address';
            }
            
            if (empty($errors)) {
                // Check if email exists
                $sql = "SELECT id, username FROM users WHERE email = ? AND status = 'active'";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    
                    // Generate reset token
                    $token = generateRandomString(32);
                    $expiry = date('Y-m-d H:i:s', time() + (24 * 60 * 60)); // 24 hours
                    
                    // Store token in database
                    $sql = "INSERT INTO password_resets (user_id, token, expiry) VALUES (?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("iss", $user['id'], $token, $expiry);
                    $stmt->execute();
                    
                    // Send email with reset link
                    $resetLink = BASE_URL . '/auth/reset_password?token=' . $token;
                    $subject = 'Password Reset Request';
                    $message = "Hello {$user['username']},\n\n";
                    $message .= "You have requested to reset your password. Please click the link below to reset your password:\n\n";
                    $message .= $resetLink . "\n\n";
                    $message .= "This link will expire in 24 hours.\n\n";
                    $message .= "If you did not request a password reset, please ignore this email.\n\n";
                    $message .= "Regards,\n";
                    $message .= APP_NAME;
                    
                    // For now, just display the reset link (in a real application, you would send an email)
                    $this->set('reset_link', $resetLink);
                    $this->set('success', true);
                } else {
                    // Email not found, but don't reveal this for security reasons
                    $this->set('success', true);
                }
            } else {
                // If we get here, there were errors
                $this->set('errors', $errors);
                $this->set('email', $email);
            }
        }
        
        // Render forgot password view
        $this->render('auth/forgot_password');
    }
    
    /**
     * Reset password action
     */
    public function reset_password() {
        // Check if user is already logged in
        if (isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
        }
        
        // Get token from query string
        $token = $this->getQuery('token');
        
        if (!$token) {
            $this->setFlashMessage('Invalid or expired token.', 'danger');
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        // Check if token exists and is valid
        $sql = "SELECT pr.user_id, pr.expiry, u.username 
                FROM password_resets pr 
                JOIN users u ON pr.user_id = u.id 
                WHERE pr.token = ? AND pr.expiry > NOW()";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $this->setFlashMessage('Invalid or expired token.', 'danger');
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        $resetData = $result->fetch_assoc();
        $this->set('token', $token);
        $this->set('username', $resetData['username']);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $password = $this->getPost('password');
            $confirmPassword = $this->getPost('confirm_password');
            
            // Validate form data
            $errors = $this->validateRequired(['password', 'confirm_password'], $_POST);
            
            // Validate password match
            if (empty($errors['password']) && empty($errors['confirm_password']) && $password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }
            
            if (empty($errors)) {
                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // Update user password
                $sql = "UPDATE users SET password = ? WHERE id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $hashedPassword, $resetData['user_id']);
                
                if ($stmt->execute()) {
                    // Delete all reset tokens for this user
                    $sql = "DELETE FROM password_resets WHERE user_id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("i", $resetData['user_id']);
                    $stmt->execute();
                    
                    // Password reset successful
                    $this->setFlashMessage('Password reset successful. You can now login with your new password.', 'success');
                    $this->redirect(BASE_URL . '/auth/login');
                } else {
                    // Password reset failed
                    $this->setFlashMessage('Password reset failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
        }
        
        // Render reset password view
        $this->render('auth/reset_password');
    }
    
    /**
     * Profile action
     */
    public function profile() {
        // Get current user
        $user = getCurrentUser();
        
        if (!$user) {
            $this->redirect(BASE_URL . '/auth/login');
        }
        
        $this->set('user', $user);
        
        // Check if form is submitted
        if ($this->isPost()) {
            // Get form data
            $fullName = $this->getPost('full_name');
            $email = $this->getPost('email');
            $currentPassword = $this->getPost('current_password');
            $newPassword = $this->getPost('new_password');
            $confirmPassword = $this->getPost('confirm_password');
            
            // Validate form data
            $errors = $this->validateRequired(['full_name', 'email'], $_POST);
            
            // Validate email
            if (empty($errors['email']) && !$this->validateEmail($email)) {
                $errors['email'] = 'Invalid email address';
            }
            
            // Check if email already exists (for another user)
            if (empty($errors['email']) && $email !== $user['email']) {
                $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->bind_param("si", $email, $user['id']);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $errors['email'] = 'Email already exists';
                }
            }
            
            // Check if password change is requested
            $changePassword = false;
            if (!empty($currentPassword) || !empty($newPassword) || !empty($confirmPassword)) {
                $changePassword = true;
                
                // Validate password fields
                if (empty($currentPassword)) {
                    $errors['current_password'] = 'Current password is required';
                }
                
                if (empty($newPassword)) {
                    $errors['new_password'] = 'New password is required';
                }
                
                if (empty($confirmPassword)) {
                    $errors['confirm_password'] = 'Confirm password is required';
                }
                
                // Validate password match
                if (!empty($newPassword) && !empty($confirmPassword) && $newPassword !== $confirmPassword) {
                    $errors['confirm_password'] = 'Passwords do not match';
                }
                
                // Verify current password
                if (!empty($currentPassword)) {
                    $sql = "SELECT password FROM users WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("i", $user['id']);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $userData = $result->fetch_assoc();
                    
                    if (!password_verify($currentPassword, $userData['password'])) {
                        $errors['current_password'] = 'Current password is incorrect';
                    }
                }
            }
            
            if (empty($errors)) {
                // Update user profile
                if ($changePassword) {
                    // Hash new password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    
                    // Update user with new password
                    $sql = "UPDATE users SET full_name = ?, email = ?, password = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("sssi", $fullName, $email, $hashedPassword, $user['id']);
                } else {
                    // Update user without changing password
                    $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
                    $stmt = $this->conn->prepare($sql);
                    $stmt->bind_param("ssi", $fullName, $email, $user['id']);
                }
                
                if ($stmt->execute()) {
                    // Profile update successful
                    $this->setFlashMessage('Profile updated successfully.', 'success');
                    $this->redirect(BASE_URL . '/auth/profile');
                } else {
                    // Profile update failed
                    $this->setFlashMessage('Profile update failed. Please try again.', 'danger');
                }
            }
            
            // If we get here, there were errors
            $this->set('errors', $errors);
            $this->set('form_data', [
                'full_name' => $fullName,
                'email' => $email
            ]);
        } else {
            // Pre-fill form with user data
            $this->set('form_data', [
                'full_name' => $user['full_name'],
                'email' => $user['email']
            ]);
        }
        
        // Render profile view
        $this->render('auth/profile');
    }
}
?>