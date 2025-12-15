<?php
// controllers/AuthController.php - Authentication Controller

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $database = new Database();
        $this->db = $database->getConnection();
        
        if($this->db === null) {
            die("Database connection failed! Please check your database settings in config/Database.php");
        }
        
        $this->user = new User($this->db);
    }

    // Show register page
    public function showRegister() {
        if(isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit();
        }
        include 'views/auth/register.php';
    }

    // Show login page
    public function showLogin() {
        if(isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit();
        }
        include 'views/auth/login.php';
    }

    // Handle registration
    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->username = $_POST['username'];
            $this->user->email = $_POST['email'];
            $this->user->password = $_POST['password'];
            $this->user->user_type = $_POST['user_type'];
            $this->user->company_name = $_POST['user_type'] == 'company' ? $_POST['company_name'] : null;

            // Validate
            if(empty($this->user->username) || empty($this->user->email) || empty($this->user->password)) {
                $_SESSION['error'] = "All fields are required!";
                header("Location: index.php?page=register");
                exit();
            }

            if($this->user->emailExists()) {
                $_SESSION['error'] = "Email already exists!";
                header("Location: index.php?page=register");
                exit();
            }

            if($this->user->register()) {
                $_SESSION['success'] = "Registration successful! Please login.";
                header("Location: index.php?page=login");
            } else {
                $_SESSION['error'] = "Registration failed!";
                header("Location: index.php?page=register");
            }
            exit();
        }
    }

    // Handle login
    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->email = $_POST['email'];
            $this->user->password = $_POST['password'];

            if($this->user->login()) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['user_type'] = $this->user->user_type;
                $_SESSION['company_name'] = $this->user->company_name;

                header("Location: index.php");
            } else {
                $_SESSION['error'] = "Invalid email or password!";
                header("Location: index.php?page=login");
            }
            exit();
        }
    }

    // Handle logout
    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }

    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Check if user is company
    public static function isCompany() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'company';
    }
}
?>