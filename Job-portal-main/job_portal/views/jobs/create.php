<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Post a New Job</h2>
        <form method="POST" action="index.php?page=create-job&action=submit">
            <div class="form-group">
                <label>Job Title *</label>
                <input type="text" name="title" required placeholder="e.g., Senior PHP Developer">
            </div>

            <div class="form-group">
                <label>Job Description *</label>
                <textarea name="description" required placeholder="Describe the role, responsibilities, and what you're looking for..."></textarea>
            </div>

            <div class="form-group">
                <label>Requirements *</label>
                <textarea name="requirements" required placeholder="List the skills, qualifications, and experience required..."></textarea>
            </div>

            <div class="form-group">
                <label>Location *</label>
                <input type="text" name="location" required placeholder="e.g., Kathmandu, Nepal">
            </div>

            <div class="form-group">
                <label>Salary Range</label>
                <input type="text" name="salary_range" placeholder="e.g., Rs. 50,000 - 80,000">
            </div>

            <div class="form-group">
                <label>Job Type *</label>
                <select name="job_type" required>
                    <option value="full-time">Full Time</option>
                    <option value="part-time">Part Time</option>
                    <option value="contract">Contract</option>
                    <option value="internship">Internship</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Post Job</button>
            <a href="index.php?page=dashboard" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>