<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'views/partials/header.php'; 
?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Create Account</h2>
        <form method="POST" action="index.php?page=register&action=submit">
            <div class="form-group">
                <label>Username *</label>
                <input type="text" name="username" required placeholder="Enter your username">
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required minlength="6" placeholder="At least 6 characters">
            </div>
            
            <div class="form-group">
                <label>Account Type *</label>
                <select name="user_type" id="user_type" required onchange="toggleCompanyField()">
                    <option value="">-- Select Account Type --</option>
                    <option value="jobseeker">Job Seeker</option>
                    <option value="company">Company</option>
                </select>
            </div>
            
            <div class="form-group" id="company_field" style="display: none;">
                <label>Company Name *</label>
                <input type="text" name="company_name" id="company_name" placeholder="Enter your company name">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">
            Already have an account? <a href="index.php?page=login">Login here</a>
        </p>
    </div>
</div>

<script>
function toggleCompanyField() {
    const userType = document.getElementById('user_type').value;
    const companyField = document.getElementById('company_field');
    const companyInput = document.getElementById('company_name');
    
    if(userType === 'company') {
        companyField.style.display = 'block';
        companyInput.required = true;
    } else {
        companyField.style.display = 'none';
        companyInput.required = false;
        companyInput.value = ''; // Clear the field
    }
}
</script>

<?php include 'views/partials/footer.php'; ?>