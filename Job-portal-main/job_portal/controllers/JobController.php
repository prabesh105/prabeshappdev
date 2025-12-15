<?php
// controllers/JobController.php - Job Controller

class JobController {
    private $db;
    private $job;
    private $application;

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $database = new Database();
        $this->db = $database->getConnection();
        
        if($this->db === null) {
            die("Database connection failed! Please check your database settings in config/Database.php");
        }
        
        $this->job = new Job($this->db);
        $this->application = new Application($this->db);
    }

    // Show all jobs with pagination
    public function index() {
        $page = isset($_GET['pg']) ? (int)$_GET['pg'] : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $jobs = $this->job->getAll($limit, $offset);
        $total_jobs = $this->job->getTotalCount();
        $total_pages = ceil($total_jobs / $limit);

        include 'views/jobs/index.php';
    }

    // Show single job
    public function show() {
        $job_id = $_GET['id'];
        $job = $this->job->getById($job_id);
        
        $has_applied = false;
        if(isset($_SESSION['user_id']) && $_SESSION['user_type'] == 'jobseeker') {
            $has_applied = $this->application->hasApplied($job_id, $_SESSION['user_id']);
        }

        include 'views/jobs/show.php';
    }

    // Show create job form
    public function create() {
        if(!AuthController::isCompany()) {
            header("Location: index.php");
            exit();
        }
        include 'views/jobs/create.php';
    }

    // Store new job
    public function store() {
        if(!AuthController::isCompany() || $_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: index.php");
            exit();
        }

        $this->job->company_id = $_SESSION['user_id'];
        $this->job->title = $_POST['title'];
        $this->job->description = $_POST['description'];
        $this->job->requirements = $_POST['requirements'];
        $this->job->location = $_POST['location'];
        $this->job->salary_range = $_POST['salary_range'];
        $this->job->job_type = $_POST['job_type'];
        $this->job->status = 'active';

        if($this->job->create()) {
            $_SESSION['success'] = "Job posted successfully!";
        } else {
            $_SESSION['error'] = "Failed to post job!";
        }
        header("Location: index.php?page=dashboard");
        exit();
    }

    // Show edit form
    public function edit() {
        if(!AuthController::isCompany()) {
            header("Location: index.php");
            exit();
        }

        $job_id = $_GET['id'];
        $job = $this->job->getById($job_id);

        if($job['company_id'] != $_SESSION['user_id']) {
            header("Location: index.php");
            exit();
        }

        include 'views/jobs/edit.php';
    }

    // Update job
    public function update() {
        if(!AuthController::isCompany() || $_SERVER['REQUEST_METHOD'] != 'POST') {
            header("Location: index.php");
            exit();
        }

        $this->job->id = $_POST['job_id'];
        $this->job->company_id = $_SESSION['user_id'];
        $this->job->title = $_POST['title'];
        $this->job->description = $_POST['description'];
        $this->job->requirements = $_POST['requirements'];
        $this->job->location = $_POST['location'];
        $this->job->salary_range = $_POST['salary_range'];
        $this->job->job_type = $_POST['job_type'];
        $this->job->status = $_POST['status'];

        if($this->job->update()) {
            $_SESSION['success'] = "Job updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update job!";
        }
        header("Location: index.php?page=dashboard");
        exit();
    }

    // Delete job
    public function delete() {
        if(!AuthController::isCompany()) {
            header("Location: index.php");
            exit();
        }

        $job_id = $_GET['id'];
        $this->job->id = $job_id;
        $this->job->company_id = $_SESSION['user_id'];

        if($this->job->delete()) {
            $_SESSION['success'] = "Job deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete job!";
        }
        header("Location: index.php?page=dashboard");
        exit();
    }

    // Company dashboard
    public function dashboard() {
        if(!AuthController::isCompany()) {
            header("Location: index.php");
            exit();
        }

        $company_id = $_SESSION['user_id'];
        $jobs = $this->job->getByCompany($company_id);
        $applications = $this->application->getByCompany($company_id);

        include 'views/dashboard/company.php';
    }
}
?>