<?php
require_once __DIR__ . '/../includes/config.php';
ensureAdmin();
$message = '';
$id = intval($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, 'SELECT loans.id, loans.amount, loans.term_months, loans.purpose, loans.status, loans.applied_at, loans.admin_comment, users.name AS user_name, users.email AS user_email, users.pan_card, users.adhar_card FROM loans JOIN users ON loans.user_id = users.id WHERE loans.id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$loan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$loan) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] === 'Approved' ? 'Approved' : 'Rejected';
    $comment = trim($_POST['admin_comment'] ?? '');
    $update = mysqli_prepare($conn, 'UPDATE loans SET status = ?, admin_comment = ? WHERE id = ?');
    mysqli_stmt_bind_param($update, 'ssi', $status, $comment, $id);
    if (mysqli_stmt_execute($update)) {
        redirect('dashboard.php');
    } else {
        $message = 'Unable to update application status.';
    }
    mysqli_stmt_close($update);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Application - Loan Portal</title>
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
            <a class="btn btn-alt nav-action" href="logout.php">Logout</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="form-panel">
            <h2>Review Application #<?php echo $loan['id']; ?></h2>
            <?php if ($message): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <div class="alert">
                <strong>User:</strong> <?php echo htmlspecialchars($loan['user_name'] . ' (' . $loan['user_email'] . ')'); ?><br>
                <strong>Amount:</strong> <?php echo number_format($loan['amount'], 2); ?><br>
                <strong>Term:</strong> <?php echo intval($loan['term_months']); ?> months<br>
                <strong>Purpose:</strong> <?php echo nl2br(htmlspecialchars($loan['purpose'])); ?><br>
                <strong>Current status:</strong> <?php echo htmlspecialchars($loan['status']); ?><br>
                <strong>Submitted:</strong> <?php echo htmlspecialchars($loan['applied_at']); ?><br>
                <strong>PAN Card:</strong> <?php echo $loan['pan_card'] ? '<a class="link-btn" href="../' . htmlspecialchars($loan['pan_card']) . '" target="_blank">View PAN</a>' : 'Not uploaded'; ?><br>
                <strong>Aadhaar Card:</strong> <?php echo $loan['adhar_card'] ? '<a class="link-btn" href="../' . htmlspecialchars($loan['adhar_card']) . '" target="_blank">View Aadhaar</a>' : 'Not uploaded'; ?>
            </div>
            <form method="post" action="">
                <div class="form-group">
                    <label for="status">Decision</label>
                    <select id="status" name="status" required>
                        <option value="Approved"<?php echo $loan['status'] === 'Approved' ? ' selected' : ''; ?>>Approved</option>
                        <option value="Rejected"<?php echo $loan['status'] === 'Rejected' ? ' selected' : ''; ?>>Rejected</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="admin_comment">Admin Comment</label>
                    <textarea id="admin_comment" name="admin_comment"><?php echo htmlspecialchars($loan['admin_comment']); ?></textarea>
                </div>
                <button class="submit-btn" type="submit">Save Decision</button>
            </form>
            <p><a class="link-btn" href="dashboard.php">Back to Dashboard</a></p>
        </section>
    </main>
</body>
</html>
