<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Browse Available Jobs</h2>
        <p>Find your dream job from our extensive listings</p>
    </div>

    <?php if(empty($jobs)): ?>
        <div class="card">
            <p>No jobs available at the moment. Check back later!</p>
        </div>
    <?php else: ?>
        <div class="job-grid">
            <?php foreach($jobs as $job): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p class="company">🏢 <?php echo htmlspecialchars($job['company_name']); ?></p>
                    <p class="location">📍 <?php echo htmlspecialchars($job['location']); ?></p>
                    <p class="salary">💰 <?php echo htmlspecialchars($job['salary_range']); ?></p>
                    <p style="margin-bottom: 15px;">
                        <span class="badge badge-<?php echo $job['status']; ?>">
                            <?php echo ucfirst($job['job_type']); ?>
                        </span>
                    </p>
                    <p><?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...</p>
                    <a href="index.php?page=job&id=<?php echo $job['id']; ?>" class="btn btn-primary" style="margin-top: 10px;">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="index.php?page=jobs&pg=<?php echo $page - 1; ?>">← Previous</a>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if($i == $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="index.php?page=jobs&pg=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if($page < $total_pages): ?>
                    <a href="index.php?page=jobs&pg=<?php echo $page + 1; ?>">Next →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include 'views/partials/footer.php'; ?>