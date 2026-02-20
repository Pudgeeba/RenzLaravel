<?php
session_start();

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $newAdmin = [
        'id' => uniqid(),
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'last_name' => $_POST['last_name'],
        'email' => $_POST['email'],
        'password' => $_POST['password'], // Hash in real app!
        'birthday' => $_POST['birthday'],
        'phone' => '+63' . $_POST['phone'],
        'address' => $_POST['address'],
        'role' => $_POST['role'] // Admin specific
    ];

    if (!isset($_SESSION['admins'])) {
        $_SESSION['admins'] = [];
    }

    // Check if email exists in admins (or users if you want unique across both)
    $emailExists = false;
    foreach ($_SESSION['admins'] as $admin) {
        if ($admin['email'] === $_POST['email']) {
            $emailExists = true;
            break;
        }
    }

    if ($emailExists) {
        $error = "Email already registered as Admin!";
    } else {
        $_SESSION['admins'][] = $newAdmin;
        $_SESSION['success_message'] = "Admin Registration successful! Please login.";
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title">Admin Registration</h1>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Create an administrative account</p>
            </div>

            <?php if (isset($error)): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="" onsubmit="return validateForm()">
                <!-- Name Fields -->
                <div class="form-group">
                    <label class="form-label" for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="middle_name">Middle Name</label>
                    <input type="text" class="form-control" id="middle_name" name="middle_name">
                </div>

                <div class="form-group">
                    <label class="form-label" for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                </div>

                <!-- Admin Role Selection -->
                <div class="form-group">
                    <label class="form-label" for="role">Admin Role</label>
                    <select class="form-control" id="role" name="role" required>
                        <option value="" disabled selected>Select Role</option>
                        <option value="System Admin">System Admin</option>
                        <option value="Barangay Admin">Barangay Admin</option>
                        <option value="MRF Admin">MRF Admin</option>
                    </select>
                </div>

                <!-- Email with Verification Sim -->
                <div class="form-group">
                    <label class="form-label" for="email">Email Address (Username)</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="email" class="form-control" id="email" name="email" required style="flex:1;">
                        <button type="button" id="verifyEmailBtn" class="btn" style="width: auto; padding: 0 15px; font-size: 0.8rem; background-color: #e5e7eb; color: #374151;" onclick="simulateEmailVerification()">Verify</button>
                    </div>
                    <span id="emailStatus" class="verification-status"></span>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <div id="passwordError" class="error-message">Password must be 8+ chars, 1 uppercase, 1 special char.</div>
                </div>

                <!-- Birthday -->
                <div class="form-group">
                    <label class="form-label" for="birthday">Birthday</label>
                    <input type="date" class="form-control" id="birthday" name="birthday" required>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <div class="input-group">
                        <div class="input-group-prepend">+63</div>
                        <input type="text" class="form-control" id="phone" name="phone" maxlength="10" placeholder="9123456789" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>

                <!-- Address -->
                <div class="form-group">
                    <label class="form-label" for="address">Complete Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Register Admin</button>
                <a href="login.php" class="btn btn-secondary">Already have an account? Login</a>
            </form>
        </div>
    </div>

    <!-- Reusing the validation script logic for consistency -->
    <script>
        function simulateEmailVerification() {
            const email = document.getElementById('email').value;
            const status = document.getElementById('emailStatus');
            const btn = document.getElementById('verifyEmailBtn');

            if (!email || !email.includes('@')) {
                alert('Please enter a valid email first.');
                return;
            }

            btn.textContent = 'Verifying...';
            btn.disabled = true;

            setTimeout(() => {
                const randomSuccess = true; 
                if (randomSuccess) {
                    status.textContent = 'Email Verified ✅';
                    status.className = 'verification-status verified';
                    btn.textContent = 'Verified';
                }
            }, 1000);
        }

        function validateForm() {
            let isValid = true;
            const password = document.getElementById('password').value;
            const passError = document.getElementById('passwordError');
            const strongRegex = /^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{8,}$/;
            
            if (!strongRegex.test(password)) {
                passError.style.display = 'block';
                isValid = false;
            } else {
                passError.style.display = 'none';
            }

            const phone = document.getElementById('phone').value;
            if (phone.length !== 10 || !phone.startsWith('9')) {
                alert('Phone number must start with 9 and be 10 digits long.');
                isValid = false;
            }

            return isValid;
        }
    </script>
</body>
</html>
