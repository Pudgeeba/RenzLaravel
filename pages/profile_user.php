<?php
session_start();

if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user']; // This is a copy, we need reference to update session
$isVerified = $user['is_verified'] ?? false;
$roleType = $_SESSION['role_type'] ?? 'user';

// Prepare Welcome Message 
$welcomeMessage = "Welcome, <strong>" . htmlspecialchars($user['first_name'] ?? '') . "</strong>";

// Sync with main session list to get latest updates if any
// (In a real DB app, we fetch from DB. Here we use session)
// For simplicity, we assume $_SESSION['logged_in_user'] is the source of truth for the current session.

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle File Upload Only
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = uniqid() . '_' . basename($_FILES['profile_pic']['name']);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadFile)) {
            $user['profile_pic'] = $uploadFile;
            $msg = "Profile picture updated successfully!";
        }
        else {
            $msg = "Error uploading file.";
        }
    }

    // Update Session
    $_SESSION['logged_in_user'] = $user;

    // Also update the main 'users' array so it persists on logout/login (simulated DB update)
    if (isset($_SESSION['users'])) {
        foreach ($_SESSION['users'] as &$u) {
            if ($u['id'] === $user['id']) {
                $u = $user;
                break;
            }
        }
    }

// $msg = "Profile updated successfully!"; // Removed generic message
}

// Mock Transaction History
$transactions = [
    ['date' => '2023-10-01', 'service' => 'Barangay Clearance Request', 'status' => 'Completed'],
    ['date' => '2023-11-15', 'service' => 'Indigency Certificate', 'status' => 'Pending'],
    ['date' => '2024-01-05', 'service' => 'Business Permit Renewal', 'status' => 'Approved'],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 2rem;
        }
        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #9ca3af;
        }
        .profile-info h2 {
            margin: 0;
            color: var(--text-color);
        }
        .profile-info p {
            margin: 5px 0 0;
            color: var(--text-muted);
        }
        .nav-tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }
        .nav-tab {
            padding: 10px 0;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            color: var(--text-muted);
        }
        .nav-tab.active {
            border-bottom-color: var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            font-weight: 600;
            color: var(--text-muted);
        }
        .status-Completed { color: var(--success-color); }
        .status-Pending { color: #f59e0b; }
        .status-Approved { color: var(--primary-color); }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">Project BIG-ES</div>
            
            <nav style="flex: 1;">
                <?php if ($roleType === 'admin'): ?>
                <a href="dashboard_admin.php" class="nav-link">
                    <ion-icon name="grid-outline"></ion-icon> Admin Dashboard
                </a>
                <?php
endif; ?>

                <a href="landing_page.php" class="nav-link">
                    <ion-icon name="home-outline"></ion-icon> Home
                </a>
                <a href="eservices.php" class="nav-link">
                    <ion-icon name="document-text-outline"></ion-icon> E-Services
                </a>
                <a href="announcements.php" class="nav-link">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>
                <a href="profile_user.php" class="nav-link active">
                    <ion-icon name="person-outline"></ion-icon> My Profile
                </a>
            </nav>

            <a href="logout.php" class="nav-link" style="margin-top: auto; color: rgba(255,255,255,0.7);">
                <ion-icon name="log-out-outline"></ion-icon> Logout
            </a>
        </div>

        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="menu-toggle" id="menuToggle">
                        <ion-icon name="menu-outline"></ion-icon>
                    </button>
                    <div style="font-weight: 500; color: var(--text-muted);">My Profile</div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <div class="welcome-text" style="color: var(--text-muted); font-size: 0.9rem; display: block;">
                        <?php echo $welcomeMessage; ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <?php if (!$isVerified): ?>
                    <div style="text-align: center; padding: 40px 20px;">
                        <div style="font-size: 4rem; color: #f59e0b; margin-bottom: 20px;">
                            <ion-icon name="time-outline"></ion-icon>
                        </div>
                        <h2 style="color: var(--text-color); margin-bottom: 10px;">Verification Pending</h2>
                        <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 25px;">
                            Your account is currently undergoing verification. Full profile access and service applications will be available once an administrator approves your request.
                        </p>
                        <a href="landing_page.php" class="btn btn-primary" style="width: auto; display: inline-block;">Return Home</a>
                    </div>
                <?php
else: ?>
                <div class="profile-header">
                    <?php if (isset($user['profile_pic'])): ?>
                        <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile" class="profile-pic">
                    <?php
    else: ?>
                        <div class="profile-pic">
                            <?php echo strtoupper(substr($user['first_name'], 0, 1)); ?>
                        </div>
                    <?php
    endif; ?>
                    
                    <div class="profile-info">
                        <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                        <p><?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>
                </div>

                <?php if ($msg): ?>
                    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo $msg; ?>
                    </div>
                <?php
    endif; ?>

                <div class="nav-tabs">
                    <div class="nav-tab active" onclick="switchTab('details')">Profile Details</div>
                    <div class="nav-tab" onclick="switchTab('history')">Transaction History</div>
                </div>

                <div id="details" class="tab-content active">
                    <div class="alert-info" style="background-color: #eff6ff; color: #1e40af; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <ion-icon name="information-circle"></ion-icon> 
                        To update your personal information, please submit a <a href="service_form.php?service=Record_Update_Request" style="font-weight: 600; color: #1e40af; text-decoration: underline;">Record Update Request</a>.
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Profile Picture Section (Editable) -->
                        <div style="background: #f9fafb; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px dashed #d1d5db;">
                            <h4 style="margin: 0 0 15px 0;">Update Profile Picture</h4>
                            <div class="form-group">
                                <label class="form-label">Upload New Photo</label>
                                <input type="file" class="form-control" name="profile_pic" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: auto;">Upload Photo</button>
                        </div>
                    </form>

                    <!-- Personal Information (Read-Only) -->
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['middle_name'] ?? ''); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;">
                    </div>
                </div>

                <div id="history" class="tab-content">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($t['date']); ?></td>
                                    <td><?php echo htmlspecialchars($t['service']); ?></td>
                                    <td class="status-<?php echo $t['status']; ?>"><?php echo htmlspecialchars($t['status']); ?></td>
                                </tr>
                            <?php
    endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php
endif; // End matches if ($isVerified) ?>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.nav-tab').forEach(el => el.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
