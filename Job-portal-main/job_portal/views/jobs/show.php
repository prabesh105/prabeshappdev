<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'views/partials/header.php'; 
?>

<div class="container">
    <?php if(isset($job) && $job): ?>
        <div class="card">
            <h2><?php echo htmlspecialchars($job['title']); ?></h2>
            
            <div style="margin: 20px 0;">
                <p><strong>🏢 Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
                <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                <p><strong>💰 Salary Range:</strong> <?php echo htmlspecialchars($job['salary_range']); ?></p>
                <p><strong>📋 Job Type:</strong> 
                    <span class="badge badge-active"><?php echo ucfirst($job['job_type']); ?></span>
                </p>
                <p><strong>📅 Posted:</strong> <?php echo date('F j, Y', strtotime($job['created_at'])); ?></p>
            </div>

            <hr style="margin: 20px 0;">

            <h3>Job Description</h3>
            <p style="white-space: pre-wrap; line-height: 1.8;"><?php echo htmlspecialchars($job['description']); ?></p>

            <h3 style="margin-top: 20px;">Requirements</h3>
            <p style="white-space: pre-wrap; line-height: 1.8;"><?php echo htmlspecialchars($job['requirements']); ?></p>

            <div style="margin-top: 30px;">
                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_type'] == 'jobseeker'): ?>
                    <?php if(isset($has_applied) && $has_applied): ?>
                        <button class="btn btn-secondary" disabled>Already Applied ✓</button>
                    <?php else: ?>
                        <a href="index.php?page=apply&job_id=<?php echo $job['id']; ?>" class="btn btn-success">Apply Now</a>
                    <?php endif; ?>
                <?php elseif(!isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=login" class="btn btn-primary">Login to Apply</a>
                <?php endif; ?>
                <a href="index.php?page=jobs" class="btn btn-secondary">Back to Jobs</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <p>Job not found!</p>
            <a href="index.php?page=jobs" class="btn btn-secondary">Back to Jobs</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'views/partials/footer.php'; ?>