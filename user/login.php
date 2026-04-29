<?php
require_once __DIR__ . '/../includes/config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Please fill in both fields.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, name, password FROM users WHERE email = ?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $name, $hash);
        if (mysqli_stmt_fetch($stmt) && password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            redirect('dashboard.php');
        } else {
            $message = 'Invalid email or password.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Loan Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand-logo" href="../index.php">Loan Portal</a>
        <button type="button" class="nav-toggle" aria-label="Toggle navigation"><span></span></button>
        <nav class="nav-links">
            <a href="../index.php">Home</a>
            <a href="login.php">User Login</a>
            <a href="register.php">Register</a>
            <a href="../admin/login.php">Admin Login</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="form-panel">
            <div class="page-header">
                <h2>User Login</h2>
                <p>Sign in to your account and manage your loan applications securely.</p>
            </div>
            <?php if ($message): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <button class="submit-btn" type="submit">Login</button>
            </form>
            <p>Don't have an account? <a class="link-btn" href="register.php">Register</a></p>
        </section>
    </main>
</body>
</html>
