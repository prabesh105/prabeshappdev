<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Apply for: <?php echo htmlspecialchars($job['title']); ?></h2>
        <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
        
        <hr style="margin: 20px 0;">

        <form method="POST" action="index.php?page=apply&action=submit">
            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
            
            <div class="form-group">
                <label>Cover Letter *</label>
                <textarea name="cover_letter" required placeholder="Tell us why you're a great fit for this position..." style="min-height: 200px;"></textarea>
            </div>

            <p style="color: #666; font-size: 0.9rem; margin-bottom: 20px;">
                <strong>Note:</strong> Make sure your profile and contact information are up to date. 
                The company will reach out to you via email if they're interested.
            </p>

            <button type="submit" class="btn btn-success">Submit Application</button>
            <a href="index.php?page=job&id=<?php echo $job['id']; ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>