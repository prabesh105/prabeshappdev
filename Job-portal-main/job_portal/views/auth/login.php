<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'views/partials/header.php'; 
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Login</h2>
        <form method="POST" action="index.php?page=login&action=submit">
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            Don't have an account? <a href="index.php?page=register">Register here</a>
        </p>
        
        
    </div>
</div>

<?php include 'views/partials/footer.php'; ?>