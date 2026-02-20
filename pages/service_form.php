<?php
session_start();
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];
$serviceType = $_GET['service'] ?? 'General Request';

// Format service name for display
$serviceDisplay = ucwords(str_replace('_', ' ', $serviceType));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo $serviceDisplay; ?></title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-color); }
        .form-control { width: 100%; padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(0, 137, 123, 0.1); }
        .form-section-title { font-size: 1.1rem; color: var(--primary-color); margin: 30px 0 15px 0; border-bottom: 1px solid var(--border-color); padding-bottom: 5px; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-brand">Project BIG-ES</div>
            <nav style="flex: 1;">
                <a href="eservices.php" class="nav-link">
                    <ion-icon name="arrow-back-outline"></ion-icon> Back to Services
                </a>
            </nav>
        </div>

        <div class="main-content">
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <h1 style="color: var(--primary-color); text-align: center; margin-bottom: 5px;">
                    <?php echo $serviceDisplay; ?>
                </h1>
                <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px;">Application Form</p>

                <form action="service_success.php" method="POST">
                    <input type="hidden" name="service_type" value="<?php echo $serviceDisplay; ?>">
                    
                    <div class="form-section-title">Applicant Information (Auto-filled)</div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" readonly style="background-color: #f3f4f6;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['address'] ?? 'Not Provided'); ?>" readonly style="background-color: #f3f4f6;">
                    </div>

                    <!-- Dynamic Fields based on Service -->
                    <div class="form-section-title">Request Details</div>

                    <?php if (strpos($serviceType, 'Residency') !== false): ?>
                        <div class="form-group">
                            <label>Years of Residency</label>
                            <input type="number" name="years_residency" class="form-control" placeholder="e.g. 5" required>
                        </div>
                    <?php endif; ?>

                    <?php if (strpos($serviceType, 'Barangay_ID') !== false): ?>
                        <div class="form-group">
                            <label>Emergency Contact Person</label>
                            <input type="text" name="emergency_contact" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Emergency Contact Number</label>
                            <input type="text" name="emergency_number" class="form-control" required>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Purpose of Request</label>
                        <textarea name="purpose" class="form-control" rows="3" placeholder="Please state the purpose of your request..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Submit Application</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
