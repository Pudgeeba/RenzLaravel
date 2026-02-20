<?php
session_start();

$error = '';
$success = '';

if (isset($_SESSION['success_message'])) {
    $success = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Auto-detect: Check Users first, then Admins
    $foundUser = false;
    $foundAdmin = false;
    $userData = null;

    // Check Users
    if (isset($_SESSION['users'])) {
        foreach ($_SESSION['users'] as $u) {
            if ($u['email'] === $email && $u['password'] === $password) {
                $foundUser = true;
                $userData = $u;
                break;
            }
        }
    }

    // Check Admins (only if not found in users, or check both if allowing same email)
    if (!$foundUser && isset($_SESSION['admins'])) {
        foreach ($_SESSION['admins'] as $a) {
            if ($a['email'] === $email && $a['password'] === $password) {
                $foundAdmin = true;
                $userData = $a;
                break;
            }
        }
    }

    if ($foundUser) {
        $_SESSION['temp_user'] = $userData;
        $_SESSION['temp_role_type'] = 'user';
        header("Location: otp.php");
        exit();
    }
    elseif ($foundAdmin) {
        $_SESSION['temp_user'] = $userData;
        $_SESSION['temp_role_type'] = 'admin';
        header("Location: otp.php");
        exit();
    }
    else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Welcome Back</h1>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Login to your account</p>
            </div>

            <?php if ($success): ?>
                <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $success; ?>
                </div>
            <?php
endif; ?>

            <?php if ($error): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php
endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
                
                <div style="margin-top: 1.5rem; text-align: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                    <p style="margin-bottom: 10px; font-size: 0.9rem;">No account yet?</p>
                    <div style="display: flex; gap: 10px;">
                        <a href="register_user.php" class="btn btn-secondary">Register as User</a>
                        <a href="register_admin.php" class="btn btn-secondary">Register as Admin</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
