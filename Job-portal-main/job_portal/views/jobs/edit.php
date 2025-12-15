<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Edit Job</h2>
        <form method="POST" action="index.php?page=edit-job&action=submit">
            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
            
            <div class="form-group">
                <label>Job Title *</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($job['title']); ?>" required>
            </div>

            <div class="form-group">
                <label>Job Description *</label>
                <textarea name="description" required><?php echo htmlspecialchars($job['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Requirements *</label>
                <textarea name="requirements" required><?php echo htmlspecialchars($job['requirements']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Location *</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($job['location']); ?>" required>
            </div>

            <div class="form-group">
                <label>Salary Range</label>
                <input type="text" name="salary_range" value="<?php echo htmlspecialchars($job['salary_range']); ?>">
            </div>

            <div class="form-group">
                <label>Job Type *</label>
                <select name="job_type" required>
                    <option value="full-time" <?php echo $job['job_type'] == 'full-time' ? 'selected' : ''; ?>>Full Time</option>
                    <option value="part-time" <?php echo $job['job_type'] == 'part-time' ? 'selected' : ''; ?>>Part Time</option>
                    <option value="contract" <?php echo $job['job_type'] == 'contract' ? 'selected' : ''; ?>>Contract</option>
                    <option value="internship" <?php echo $job['job_type'] == 'internship' ? 'selected' : ''; ?>>Internship</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="active" <?php echo $job['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="closed" <?php echo $job['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Job</button>
            <a href="index.php?page=dashboard" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>