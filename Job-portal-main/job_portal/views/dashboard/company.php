<?php include 'views/partials/header.php'; ?>

<div class="container">
    <div class="card">
        <h2>Company Dashboard</h2>
        <p>Welcome back, <?php echo htmlspecialchars($_SESSION['company_name']); ?>!</p>
    </div>

    <div class="dashboard-grid">
        <div class="stat-card">
            <h3><?php echo count($jobs); ?></h3>
            <p>Total Jobs Posted</p>
        </div>
        <div class="stat-card">
            <h3><?php echo count($applications); ?></h3>
            <p>Total Applications</p>
        </div>
        <div class="stat-card">
            <h3><?php echo count(array_filter($jobs, function($j) { return $j['status'] == 'active'; })); ?></h3>
            <p>Active Jobs</p>
        </div>
    </div>

    <div class="card">
        <h2>Your Job Listings</h2>
        <a href="index.php?page=create-job" class="btn btn-success" style="margin-bottom: 20px;">+ Post New Job</a>
        
        <?php if(empty($jobs)): ?>
            <p>You haven't posted any jobs yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($jobs as $job): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($job['title']); ?></td>
                            <td><?php echo htmlspecialchars($job['location']); ?></td>
                            <td><?php echo ucfirst($job['job_type']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $job['status']; ?>">
                                    <?php echo ucfirst($job['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($job['created_at'])); ?></td>
                            <td>
                                <a href="index.php?page=edit-job&id=<?php echo $job['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.85rem;">Edit</a>
                                <a href="index.php?page=delete-job&id=<?php echo $job['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85rem;" onclick="return confirm('Are you sure you want to delete this job?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Recent Applications</h2>
        
        <?php if(empty($applications)): ?>
            <p>No applications received yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Applied On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($applications as $app): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                            <td><?php echo htmlspecialchars($app['username']); ?></td>
                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($app['applied_at'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $app['status']; ?>">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="index.php?page=update-application" style="display: inline;">
                                    <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="padding: 5px;">
                                        <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="reviewed" <?php echo $app['status'] == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                        <option value="accepted" <?php echo $app['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                        <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>