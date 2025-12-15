<?php
// models/Application.php - Application Model

class Application {
    private $conn;
    private $table = "applications";

    public $id;
    public $job_id;
    public $jobseeker_id;
    public $cover_letter;
    public $resume_path;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create application
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (job_id, jobseeker_id, cover_letter, resume_path, status) 
                  VALUES (:job_id, :jobseeker_id, :cover_letter, :resume_path, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":job_id", $this->job_id);
        $stmt->bindParam(":jobseeker_id", $this->jobseeker_id);
        $stmt->bindParam(":cover_letter", $this->cover_letter);
        $stmt->bindParam(":resume_path", $this->resume_path);
        $stmt->bindParam(":status", $this->status);
        
        return $stmt->execute();
    }

    // Get applications by job
    public function getByJob($job_id) {
        $query = "SELECT a.*, u.username, u.email 
                  FROM " . $this->table . " a
                  LEFT JOIN users u ON a.jobseeker_id = u.id
                  WHERE a.job_id = :job_id
                  ORDER BY a.applied_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":job_id", $job_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get applications by company
    public function getByCompany($company_id) {
        $query = "SELECT a.*, j.title as job_title, u.username, u.email 
                  FROM " . $this->table . " a
                  LEFT JOIN jobs j ON a.job_id = j.id
                  LEFT JOIN users u ON a.jobseeker_id = u.id
                  WHERE j.company_id = :company_id
                  ORDER BY a.applied_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":company_id", $company_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Check if user already applied
    public function hasApplied($job_id, $jobseeker_id) {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE job_id = :job_id AND jobseeker_id = :jobseeker_id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":job_id", $job_id);
        $stmt->bindParam(":jobseeker_id", $jobseeker_id);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Update application status
    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
}
?>