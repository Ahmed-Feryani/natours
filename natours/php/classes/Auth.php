<?php

class Auth {
    private $db;
    private $conn;
    private $user;

    public function __construct(Database $database, User $user) {
        $this->db = $database;
        $this->conn = $database->getConnection();
        $this->user = $user;
    }

    /**
     * Register a new user
     */
    public function signup($name, $email, $password, $confirmPassword) {
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if ($password !== $confirmPassword) {
            return ['success' => false, 'message' => 'Passwords do not match'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        // Check if email exists
        if ($this->user->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        // Hash password and insert user
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')"
        );
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Account created successfully. Please login.'];
        }
        return ['success' => false, 'message' => 'Error creating account'];
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }

        $user = $this->user->getUserByEmail($email);

        if ($user === null) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return ['success' => true, 'message' => 'Login successful', 'data' => ['redirect' => 'index.php']];
    }

    /**
     * Logout user
     */
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current user ID
     */
    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user role
     */
    public function getCurrentUserRole() {
        return $_SESSION['user_role'] ?? 'user';
    }

    /**
     * Get current user info
     */
    public function getCurrentUserInfo() {
        if ($this->isLoggedIn()) {
            return [
                'name' => $_SESSION['user_name'],
                'role' => $_SESSION['user_role'],
                'email' => $_SESSION['user_email'],
                'id' => $_SESSION['user_id']
            ];
        }
        return null;
    }

    /**
     * Require login - redirects if not logged in
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }

    /**
     * Require admin role - redirects if not admin
     */
    public function requireAdmin() {
        $this->requireLogin();
        if ($this->getCurrentUserRole() !== 'admin') {
            json_response(false, 'Admin access required');
            exit();
        }
    }
}
