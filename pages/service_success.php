<?php
session_start();
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

$serviceType = $_POST['service_type'] ?? 'Service Request';
$refNumber = 'TRX-' . strtoupper(substr(md5(time()), 0, 8)); // Random simulated Ref ID
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Successful</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <div class="dashboard-layout" style="justify-content: center; align-items: center; background-color: #f3f4f6;">
        <div class="card" style="text-align: center; max-width: 500px; padding: 40px;">
            <div style="font-size: 5rem; color: var(--primary-color); margin-bottom: 20px;">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
            </div>
            
            <h1 style="color: var(--text-color); margin-bottom: 10px;">Application Submitted!</h1>
            <p style="color: var(--text-muted); margin-bottom: 30px;">
                Your request for <strong><?php echo htmlspecialchars($serviceType); ?></strong> has been successfully submitted.
            </p>

            <div style="background-color: #ecfccb; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px dashed #84cc16;">
                <span style="display: block; font-size: 0.9rem; color: #3f6212; margin-bottom: 5px;">Transaction Reference Number</span>
                <strong style="font-size: 1.5rem; color: #365314; letter-spacing: 2px;"><?php echo $refNumber; ?></strong>
            </div>

            <p style="font-size: 0.9rem; margin-bottom: 30px;">
                You will receive a notification once your request has been processed. Please save your reference number.
            </p>

            <a href="landing_page.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</body>
</html>
