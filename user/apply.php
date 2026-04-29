<?php
require_once __DIR__ . '/../includes/config.php';
ensureUser();
$userId = $_SESSION['user_id'];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = floatval($_POST['amount'] ?? 0);
    $term = intval($_POST['term_months'] ?? 0);
    $purpose = trim($_POST['purpose'] ?? '');

    if ($amount <= 0 || $term <= 0 || $purpose === '') {
        $message = 'Please provide valid loan details.';
    } else {
        $status = 'Pending';
        $stmt = mysqli_prepare($conn, 'INSERT INTO loans (user_id, amount, term_months, purpose, status) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'idiss', $userId, $amount, $term, $purpose, $status);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            redirect('dashboard.php');
        } else {
            $message = 'Unable to submit the application. Try again.';
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Loan - Loan Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand-logo" href="../index.php">Loan Portal</a>
        <button type="button" class="nav-toggle" aria-label="Toggle navigation"><span></span></button>
        <nav class="nav-links">
            <a href="../index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="kyc.php">KYC</a>
            <a class="btn btn-alt nav-action" href="logout.php">Logout</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="form-panel">
            <h2>Loan Application</h2>
            <?php if ($message): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="amount">Loan Amount</label>
                    <input id="amount" type="number" step="0.01" min="100" name="amount" required>
                </div>
                <div class="form-group">
                    <label for="term_months">Repayment Term (months)</label>
                    <input id="term_months" type="number" min="1" name="term_months" required>
                </div>
                <div class="form-group">
                    <label for="purpose">Purpose of Loan</label>
                    <textarea id="purpose" name="purpose" required></textarea>
                </div>
                <button class="submit-btn" type="submit">Submit Application</button>
            </form>
            <p><a class="link-btn" href="dashboard.php">Back to Dashboard</a></p>
        </section>
    </main>
</body>
</html>
