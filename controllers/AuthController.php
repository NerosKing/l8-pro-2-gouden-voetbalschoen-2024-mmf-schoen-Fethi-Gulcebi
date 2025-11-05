<?php
/**
 * Authentication Controller
 * Handles user authentication operations
 */

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        // Ensure session is started (but don't start if already active)
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    /**
     * Register a new user
     */
    public function register($username, $email, $password, $confirmPassword) {
        $errors = [];

        // Validation
        if (empty($username)) {
            $errors[] = "Gebruikersnaam is verplicht";
        }

        if (empty($email)) {
            $errors[] = "E-mail is verplicht";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Ongeldig e-mailadres";
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = "Dit e-mailadres is al geregistreerd";
        }

        if (empty($password)) {
            $errors[] = "Wachtwoord is verplicht";
        } elseif (strlen($password) < 6) {
            $errors[] = "Wachtwoord moet minimaal 6 tekens zijn";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Wachtwoorden komen niet overeen";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Create user
        $userId = $this->userModel->create($username, $email, $password, 'volunteer');

        if ($userId) {
            return ['success' => true, 'message' => 'Registratie succesvol! Je kunt nu inloggen.'];
        } else {
            return ['success' => false, 'errors' => ['Er is een fout opgetreden bij de registratie']];
        }
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $errors = [];

        // Validation
        if (empty($email)) {
            $errors[] = "E-mail is verplicht";
        }

        if (empty($password)) {
            $errors[] = "Wachtwoord is verplicht";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Find user
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return ['success' => false, 'errors' => ['Ongeldige inloggegevens']];
        }

        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password_hash'])) {
            return ['success' => false, 'errors' => ['Ongeldige inloggegevens']];
        }

        // Create session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;

        return ['success' => true, 'user' => $user];
    }

    /**
     * Logout user
     */
    public function logout() {
        session_unset();
        session_destroy();
        return ['success' => true];
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin() {
        return $this->isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    /**
     * Require login (redirect if not logged in)
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Require admin (redirect if not admin)
     */
    public function requireAdmin() {
        $this->requireLogin();

        if (!$this->isAdmin()) {
            header('Location: index.php');
            exit;
        }
    }

    /**
     * Get current user data
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }
}

