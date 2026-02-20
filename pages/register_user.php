<?php
session_start();

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic PHP simulation of saving to "database" (session)
    $newUser = [
        'id' => uniqid(),
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'last_name' => $_POST['last_name'],
        'email' => $_POST['email'],
        'password' => $_POST['password'], // In a real app, hash this!
        'birthday' => $_POST['birthday'],
        'phone' => '+63' . $_POST['phone'],
        'address' => $_POST['address'],
        'role' => 'user',
        'status' => 'Unverified',
        'is_verified' => false
    ];

    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }

    // Simple check if email exists
    $emailExists = false;
    foreach ($_SESSION['users'] as $user) {
        if ($user['email'] === $_POST['email']) {
            $emailExists = true;
            break;
        }
    }

    if ($emailExists) {
        $error = "Email already registered!";
    }
    else {
        $_SESSION['users'][] = $newUser;
        $_SESSION['success_message'] = "Registration successful! Please login.";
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
    <title>User Registration - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="card-title">User Registration</h1>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Create your account</p>
            </div>

            <?php if (isset($error)): ?>
                <div style="background-color: #fee2e2; color: #ef4444; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php
endif; ?>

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

                <!-- Email with Verification Sim -->
                <div class="form-group">
                    <label class="form-label" for="email">Email Address (Username)</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="email" class="form-control" id="email" name="email" required style="flex:1;">
                        <button type="button" id="verifyEmailBtn" class="btn" style="width: auto; padding: 0 15px; font-size: 0.8rem; background-color: #e5e7eb; color: #374151;" onclick="simulateEmailVerification()">Verify</button>
                    </div>
                    <span id="emailStatus" class="verification-status"></span>
                    <input type="hidden" id="isEmailVerified" value="false">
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

                <!-- Civil Status -->
                <div class="form-group">
                    <label class="form-label" for="civil_status">Civil Status</label>
                    <select name="civil_status" id="civil_status" class="form-control" required>
                        <option value="" disabled selected>Select Status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Separated">Separated</option>
                        <option value="Solo Parent">Solo Parent</option>
                    </select>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <div class="input-group">
                        <div class="input-group-prepend">+63</div>
                        <input type="text" class="form-control" id="phone" name="phone" maxlength="10" placeholder="9123456789" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                    <div id="phoneError" class="error-message">Must start with 9 and be 10 digits total.</div>
                </div>

                <!-- Address -->
                <div class="form-group">
                    <label class="form-label" for="address">Complete Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">Register</button>
                <a href="login.php" class="btn btn-secondary">Already have an account? Login</a>
            </form>
        </div>
    </div>

    <script>
        function simulateEmailVerification() {
            const email = document.getElementById('email').value;
            const status = document.getElementById('emailStatus');
            const btn = document.getElementById('verifyEmailBtn');
            const hiddenInput = document.getElementById('isEmailVerified');

            if (!email || !email.includes('@')) {
                alert('Please enter a valid email first.');
                return;
            }

            btn.textContent = 'Verifying...';
            btn.disabled = true;

            // Simulate network request delay
            setTimeout(() => {
                const randomSuccess = Math.random() > 0.0; // 100% success for demo, normally would be response
                if (randomSuccess) {
                    status.textContent = 'Email Verified ✅';
                    status.className = 'verification-status verified';
                    hiddenInput.value = 'true';
                    btn.textContent = 'Verified';
                } else {
                    status.textContent = 'Verification Failed ❌';
                    status.className = 'verification-status unverified';
                    btn.textContent = 'Retry';
                    btn.disabled = false;
                }
            }, 1000); // 1 second delay
        }

        function validateForm() {
            let isValid = true;

            // Password Validation
            const password = document.getElementById('password').value;
            const passError = document.getElementById('passwordError');
            // Regex: At least 8 chars, 1 uppercase, 1 special char
            // Special chars can be anything not alphanumeric commonly
            const passRegex = /^(?=.*[A-Z])(?=.*[!@#$&*])(?=.*[0-9].*|[a-z].*).{8,}$/;
            // Tweaking regex to strictly match requirement: 8 chars, 1 upper, 1 special
            // Ideally: (?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{8,}
            const strongRegex = /^(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).{8,}$/;
            
            if (!strongRegex.test(password)) {
                passError.style.display = 'block';
                isValid = false;
            } else {
                passError.style.display = 'none';
            }

            // Phone Validation
            const phone = document.getElementById('phone').value;
            const phoneError = document.getElementById('phoneError');
            if (phone.length !== 10 || !phone.startsWith('9')) {
                phoneError.style.display = 'block';
                isValid = false;
            } else {
                phoneError.style.display = 'none';
            }

            // Email Verification Check (Optional enforcement)
            // const isVerified = document.getElementById('isEmailVerified').value;
            // if (isVerified !== 'true') {
            //     alert('Please verify your email address first.');
            //     isValid = false;
            // }

            return isValid;
        }

        // Real-time phone validation to prevent non-numbers
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value;
            if (value.length > 0 && value[0] !== '9') {
                // Determine if they tried to type something else or just paste
                // We enforce starting with 9 if they type
            }
        });
    </script>
</body>
</html>
