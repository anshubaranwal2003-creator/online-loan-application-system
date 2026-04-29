<?php
require_once __DIR__ . '/../includes/config.php';
ensureUser();
$userId = $_SESSION['user_id'];
$message = '';
$errors = [];
$uploadDir = __DIR__ . '/../uploads/';
$uploadPath = 'uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$stmt = mysqli_prepare($conn, 'SELECT pan_card, adhar_card, kyc_status, kyc_submitted_at FROM users WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $panCard, $adharCard, $kycStatus, $kycSubmittedAt);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];

function processFileUpload($fieldName, $prefix)
{
    global $allowedTypes, $uploadDir, $uploadPath, $errors;

    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Error uploading {$fieldName}.";
        return null;
    }

    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension'] ?? '');
    if (!in_array($extension, $allowedTypes, true)) {
        $errors[] = "{$fieldName} must be JPG, PNG, or PDF.";
        return null;
    }

    $baseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileInfo['filename']);
    $finalName = sprintf('%s_%s_%s.%s', $prefix, $baseName, uniqid(), $extension);
    $destination = $uploadDir . $finalName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $uploadPath . $finalName;
    }

    $errors[] = "Unable to save {$fieldName} file.";
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPan = processFileUpload('pan_card', 'pan');
    $newAdhar = processFileUpload('adhar_card', 'adhar');

    if ($newPan === null && $newAdhar === null && empty($errors)) {
        $errors[] = 'Please choose at least one file to upload.';
    }

    if (empty($errors)) {
        if ($newPan !== null && $newAdhar !== null) {
            $update = mysqli_prepare($conn, 'UPDATE users SET pan_card = ?, adhar_card = ?, kyc_status = ?, kyc_submitted_at = NOW() WHERE id = ?');
            $status = 'Pending';
            mysqli_stmt_bind_param($update, 'sssi', $newPan, $newAdhar, $status, $userId);
        } elseif ($newPan !== null) {
            $update = mysqli_prepare($conn, 'UPDATE users SET pan_card = ?, kyc_status = ?, kyc_submitted_at = NOW() WHERE id = ?');
            $status = 'Pending';
            mysqli_stmt_bind_param($update, 'ssi', $newPan, $status, $userId);
        } else {
            $update = mysqli_prepare($conn, 'UPDATE users SET adhar_card = ?, kyc_status = ?, kyc_submitted_at = NOW() WHERE id = ?');
            $status = 'Pending';
            mysqli_stmt_bind_param($update, 'ssi', $newAdhar, $status, $userId);
        }

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            redirect('dashboard.php');
        }

        $errors[] = 'Unable to save KYC documents. Please try again.';
        mysqli_stmt_close($update);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KYC Upload - Loan Portal</title>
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
            <a href="apply.php">Apply</a>
            <a class="btn btn-alt nav-action" href="logout.php">Logout</a>
        </nav>
    </header>
    <main class="container fade-in">
        <section class="form-panel">
            <div class="page-header">
                <h2>KYC Documents</h2>
                <p>Upload your PAN and Aadhaar documents so your application can be verified.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert">
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($panCard || $adharCard): ?>
                <div class="table-card">
                    <h3>Existing KYC Files</h3>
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
                                <th>Last Updated</th>
                                <td><?php echo $kycSubmittedAt ? htmlspecialchars($kycSubmittedAt) : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>KYC Status</th>
                                <td><?php echo htmlspecialchars($kycStatus); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <form method="post" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="pan_card">PAN Card (JPG, PNG, PDF)</label>
                    <input id="pan_card" type="file" name="pan_card" accept="image/jpeg,image/png,application/pdf">
                </div>
                <div class="form-group">
                    <label for="adhar_card">Aadhaar Card (JPG, PNG, PDF)</label>
                    <input id="adhar_card" type="file" name="adhar_card" accept="image/jpeg,image/png,application/pdf">
                </div>
                <button class="submit-btn" type="submit">Upload Documents</button>
            </form>
            <p><a class="link-btn" href="dashboard.php">Back to Dashboard</a></p>
        </section>
    </main>
</body>
</html>
