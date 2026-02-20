<?php
session_start();

// Ensure user has passed the login screen
if (!isset($_SESSION['temp_user'])) {
    header("Location: login.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];
    
    // Simulation: Accept any 6-digit code or specific test code
    if (preg_match('/^[0-9]{6}$/', $otp)) {
        // OTP Logic Success
        $user = $_SESSION['temp_user'];
        $roleType = $_SESSION['temp_role_type'];
        
        // Finalize Login
        $_SESSION['logged_in_user'] = $user;
        $_SESSION['role_type'] = $roleType;
        
        // Clear temp
        unset($_SESSION['temp_user']);
        unset($_SESSION['temp_role_type']);
        
        // Check role for redirection
        if ($roleType === 'admin') {
            header("Location: dashboard_admin.php");
        } else {
            header("Location: landing_page.php");
        }
        exit();
    } else {
        $error = "Invalid OTP. Please enter a 6-digit code.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Two-Factor Authentication</h1>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Enter the 6-digit code sent to your device</p>
                <div style="background-color: #eff6ff; color: #1e40af; padding: 0.5rem; border-radius: 0.25rem; margin-top: 10px; font-size: 0.875rem;">
                    (Simulation: Enter any 6-digit code, e.g., 123456)
                </div>
            </div>

            <?php if ($error): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="otp">OTP Code</label>
                    <input type="text" class="form-control" id="otp" name="otp" maxlength="6" placeholder="000000" required style="text-align: center; letter-spacing: 5px; font-size: 1.5rem;" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>

                <button type="submit" class="btn btn-primary">Verify & Login</button>
                <a href="login.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
