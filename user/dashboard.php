<?php
require_once __DIR__ . '/../includes/config.php';
ensureUser();
$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

$kycQuery = mysqli_prepare($conn, 'SELECT pan_card, adhar_card, kyc_status, kyc_submitted_at FROM users WHERE id = ?');
mysqli_stmt_bind_param($kycQuery, 'i', $userId);
mysqli_stmt_execute($kycQuery);
mysqli_stmt_bind_result($kycQuery, $panCard, $adharCard, $kycStatus, $kycSubmittedAt);
mysqli_stmt_fetch($kycQuery);
mysqli_stmt_close($kycQuery);

$query = mysqli_prepare($conn, 'SELECT id, amount, term_months, purpose, status, applied_at, admin_comment FROM loans WHERE user_id = ? ORDER BY applied_at DESC');
mysqli_stmt_bind_param($query, 'i', $userId);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Loan Portal</title>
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
        <section class="dashboard-card">
            <div class="page-header">
                <h2>Welcome, <?php echo htmlspecialchars($userName); ?></h2>
                <p>Manage your loan applications and track approval status in one place.</p>
            </div>
            <div class="card-actions">
                <a class="btn" href="apply.php">Apply for a Loan</a>
                <a class="btn btn-alt" href="logout.php">Logout</a>
                <a class="btn" href="kyc.php">KYC Documents</a>
            </div>
            <div class="table-card">
                <h3>KYC Details</h3>
                <?php if (!$panCard && !$adharCard): ?>
                    <div class="alert">You have not uploaded your PAN or Aadhaar documents yet.</div>
                <?php else: ?>
                    <table>
                        <tbody>
                            <tr>
                                <th>PAN Card</th>
                                <td><?php echo $panCard ? '<a class="link-btn" href="../' . htmlspecialchars($panCard) . '" target="_blank">View PAN</a>' : 'Not uploaded'; ?></td>
                            </tr>
                            <tr>
                                <th>Aadhaar Card</th>
                                <td><?php echo $adharCard ? '<a class="link-btn" href="../' . htmlspecialchars($adharCard) . '" target="_blank">View Aadhaar</a>' : 'Not uploaded'; ?></td>
                            </tr>
                            <tr>
                                <th>KYC Status</th>
                                <td><?php echo htmlspecialchars($kycStatus); ?></td>
                            </tr>
                            <tr>
                                <th>Submitted</th>
                                <td><?php echo $kycSubmittedAt ? htmlspecialchars($kycSubmittedAt) : '-'; ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <div class="alert">You have not submitted any loan applications yet.</div>
            <?php else: ?>
                <div class="table-card">
                    <h3>Your Applications</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Amount</th>
                                <th>Term</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Admin Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($loan = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $loan['id']; ?></td>
                                    <td><?php echo number_format($loan['amount'], 2); ?></td>
                                    <td><?php echo intval($loan['term_months']); ?> months</td>
                                    <td class="status-label"><?php echo htmlspecialchars($loan['status']); ?></td>
                                    <td><?php echo htmlspecialchars($loan['applied_at']); ?></td>
                                    <td><?php echo htmlspecialchars($loan['admin_comment'] ?: '-'); ?></td>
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
