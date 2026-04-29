<?php
require_once __DIR__ . '/../includes/config.php';
ensureAdmin();
$adminName = $_SESSION['admin_username'];

$query = mysqli_query($conn, 'SELECT loans.id, loans.amount, loans.term_months, loans.purpose, loans.status, loans.applied_at, loans.admin_comment, users.name AS user_name, users.email AS user_email FROM loans JOIN users ON loans.user_id = users.id ORDER BY loans.applied_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Loan Portal</title>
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
            <a href="verify.php">Verify</a>
            <a class="btn btn-alt nav-action" href="logout.php">Logout</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="dashboard-card">
            <div class="page-header">
                <h2>Admin Dashboard</h2>
                <p>Welcome back, <?php echo htmlspecialchars($adminName); ?>. Review user loan requests and update status.</p>
            </div>
            <div class="card-actions">
                <a class="btn btn-alt" href="logout.php">Logout</a>
            </div>
            <?php if (mysqli_num_rows($query) === 0): ?>
                <div class="alert">No loan applications have been submitted yet.</div>
            <?php else: ?>
                <div class="table-card">
                    <h3>Loan Applications</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Term</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($loan = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?php echo $loan['id']; ?></td>
                                    <td><?php echo htmlspecialchars($loan['user_name'] . ' (' . $loan['user_email'] . ')'); ?></td>
                                    <td><?php echo number_format($loan['amount'], 2); ?></td>
                                    <td><?php echo intval($loan['term_months']); ?> months</td>
                                    <td class="status-label"><?php echo htmlspecialchars($loan['status']); ?></td>
                                    <td><?php echo htmlspecialchars($loan['applied_at']); ?></td>
                                    <td><a class="btn" href="verify.php?id=<?php echo $loan['id']; ?>">Review</a></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
