<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elevate Workforce Solutions - Job Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="navbar">
        <div class="container">
            <h1>🚀 Elevate Workforce Solutions</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="index.php?page=jobs">Jobs</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['user_type'] == 'company'): ?>
                        <a href="index.php?page=dashboard">Dashboard</a>
                        <a href="index.php?page=create-job">Post Job</a>
                    <?php endif; ?>
                    <a href="index.php?page=logout">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
                <?php else: ?>
                    <a href="index.php?page=login">Login</a>
                    <a href="index.php?page=register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="container">
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success']); 
                unset($_SESSION['success']);
                ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="container">
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error']); 
                unset($_SESSION['error']);
                ?>
            </div>
        </div>
    <?php endif; ?>