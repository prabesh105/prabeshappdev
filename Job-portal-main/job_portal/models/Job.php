<?php
// models/Job.php - Job Model

class Job {
    private $conn;
    private $table = "jobs";

    public $id;
    public $company_id;
    public $title;
    public $description;
    public $requirements;
    public $location;
    public $salary_range;
    public $job_type;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create job
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (company_id, title, description, requirements, location, salary_range, job_type, status) 
                  VALUES (:company_id, :title, :description, :requirements, :location, :salary_range, :job_type, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":company_id", $this->company_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":requirements", $this->requirements);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":salary_range", $this->salary_range);
        $stmt->bindParam(":job_type", $this->job_type);
        $stmt->bindParam(":status", $this->status);
        
        return $stmt->execute();
    }

    // Get all jobs with pagination
    public function getAll($limit, $offset) {
        $query = "SELECT j.*, u.company_name 
                  FROM " . $this->table . " j
                  LEFT JOIN users u ON j.company_id = u.id
                  WHERE j.status = 'active'
                  ORDER BY j.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get total job count
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Get job by ID
    public function getById($id) {
        $query = "SELECT j.*, u.company_name, u.email as company_email 
                  FROM " . $this->table . " j
                  LEFT JOIN users u ON j.company_id = u.id
                  WHERE j.id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get jobs by company
    public function getByCompany($company_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE company_id = :company_id 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":company_id", $company_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update job
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, 
                      description = :description, 
                      requirements = :requirements, 
                      location = :location, 
                      salary_range = :salary_range, 
                      job_type = :job_type, 
                      status = :status
                  WHERE id = :id AND company_id = :company_id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":requirements", $this->requirements);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":salary_range", $this->salary_range);
        $stmt->bindParam(":job_type", $this->job_type);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":company_id", $this->company_id);
        
        return $stmt->execute();
    }

    // Delete job
    public function delete() {
        $query = "DELETE FROM " . $this->table . " 
                  WHERE id = :id AND company_id = :company_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":company_id", $this->company_id);
        
        return $stmt->execute();
    }
}
?>