<?php
require_once __DIR__ . '/../includes/config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Please fill in both fields.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, password FROM admin WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id, $hash);
        if (mysqli_stmt_fetch($stmt)) {
            if (password_verify($password, $hash) || $password === $hash) {
                $_SESSION['admin_id'] = $id;
                $_SESSION['admin_username'] = $username;
                redirect('dashboard.php');
            } else {
                $message = 'Invalid username or password.';
            }
        } else {
            $message = 'Invalid username or password.';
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
    <title>Admin Login - Loan Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand-logo" href="../index.php">Loan Portal</a>
        <button type="button" class="nav-toggle" aria-label="Toggle navigation"><span></span></button>
        <nav class="nav-links">
            <a href="../index.php">Home</a>
            <a href="login.php">Admin Login</a>
            <a href="../user/login.php">User Login</a>
            <a href="../user/register.php">User Register</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="form-panel">
            <div class="page-header">
                <h2>Admin Login</h2>
                <p>Access the admin dashboard to review and approve loan requests.</p>
            </div>
            <?php if ($message): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <button class="submit-btn" type="submit">Login</button>
            </form>
            <p>Use the default admin credentials provided in the README.</p>
        </section>
    </main>
</body>
</html>
