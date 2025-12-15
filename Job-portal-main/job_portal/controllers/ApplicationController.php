<?php
// controllers/ApplicationController.php - Application Controller

class ApplicationController {
    private $db;
    private $application;
    private $job;

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $database = new Database();
        $this->db = $database->getConnection();
        
        if($this->db === null) {
            die("Database connection failed! Please check your database settings in config/Database.php");
        }
        
        $this->application = new Application($this->db);
        $this->job = new Job($this->db);
    }

    // Show apply form
    public function create() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'jobseeker') {
            $_SESSION['error'] = "Please login as job seeker to apply!";
            header("Location: index.php?page=login");
            exit();
        }

        $job_id = $_GET['job_id'];
        $job = $this->job->getById($job_id);

        // Check if already applied
        if($this->application->hasApplied($job_id, $_SESSION['user_id'])) {
            $_SESSION['error'] = "You have already applied for this job!";
            header("Location: index.php?page=job&id=" . $job_id);
            exit();
        }

        include 'views/applications/create.php';
    }

    // Submit application
    public function store() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'jobseeker') {
            header("Location: index.php?page=login");
            exit();
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->application->job_id = $_POST['job_id'];
            $this->application->jobseeker_id = $_SESSION['user_id'];
            $this->application->cover_letter = $_POST['cover_letter'];
            $this->application->resume_path = null; // For simplicity, not handling file upload
            $this->application->status = 'pending';

            if($this->application->create()) {
                $_SESSION['success'] = "Application submitted successfully!";
                header("Location: index.php?page=job&id=" . $_POST['job_id']);
            } else {
                $_SESSION['error'] = "Failed to submit application!";
                header("Location: index.php?page=apply&job_id=" . $_POST['job_id']);
            }
            exit();
        }
    }

    // Update application status (for companies)
    public function updateStatus() {
        if(!AuthController::isCompany()) {
            header("Location: index.php");
            exit();
        }

        $application_id = $_POST['application_id'];
        $status = $_POST['status'];

        if($this->application->updateStatus($application_id, $status)) {
            $_SESSION['success'] = "Application status updated!";
        } else {
            $_SESSION['error'] = "Failed to update status!";
        }
        header("Location: index.php?page=dashboard");
        exit();
    }
}
?>