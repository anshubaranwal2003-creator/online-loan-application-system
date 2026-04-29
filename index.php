<?php
require_once __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Application Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand-logo" href="index.php">Loan Portal</a>
        <button type="button" class="nav-toggle" aria-label="Toggle navigation"><span></span></button>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="user/login.php">User Login</a>
            <a href="user/register.php">Register</a>
            <a href="admin/login.php">Admin Login</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="hero-card">
            <div class="page-header">
                <h1>Welcome to the Loan Application Portal</h1>
                <p>Apply for loans, review application status, and let administrators manage approvals securely from one dashboard.</p>
            </div>
            <div class="card-actions">
                <a class="btn" href="user/register.php">Create User Account</a>
                <a class="btn" href="user/login.php">User Login</a>
                <a class="btn btn-alt" href="admin/login.php">Admin Login</a>
            </div>
            <div class="alert" style="margin-top: 24px;">
                <strong>Tip:</strong> Please login through the appropriate page. User dashboard requires user login and admin dashboard requires admin login.
            </div>
            <div class="footer">
                <p>Use this home page to access all sections of the loan portal.</p>
            </div>
        </section>
    </main>
</body>
</html>
