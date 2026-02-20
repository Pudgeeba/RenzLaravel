<?php
session_start();

if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isSystemAdmin = ($user['role'] === 'System Admin');

    // Only update personal info if System Admin
    if ($isSystemAdmin) {
        $user['first_name'] = $_POST['first_name'];
        $user['middle_name'] = $_POST['middle_name'];
        $user['last_name'] = $_POST['last_name'];
        $user['phone'] = $_POST['phone'];
        $user['email'] = $_POST['email'];
        $msg = "Profile updated successfully!";
    }
    else {
        // If not system admin, we only expect file upload, but we set a default msg for clarity if they try to hack it
        if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
        // In case they submit form without file and not sys admin
        // We don't error out, just don't update info
        }
    }

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = uniqid() . '_' . basename($_FILES['profile_pic']['name']);
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadFile)) {
            $user['profile_pic'] = $uploadFile;
        }
        else {
            $msg = "Error uploading file.";
        }
    }

    $_SESSION['logged_in_user'] = $user;

    // Update main array
    if (isset($_SESSION['admins'])) {
        foreach ($_SESSION['admins'] as &$a) {
            if ($a['id'] === $user['id']) {
                $a = $user;
                break;
            }
        }
    }

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        // ... (upload logic stays same) ...
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $uploadFile)) {
            $user['profile_pic'] = $uploadFile;
            $msg = "Profile picture updated successfully!";
            if ($isSystemAdmin) {
                $msg = "Profile updated successfully!"; // General success for admin
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - AntiGravity Simulation</title>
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
        .profile-info h2 { margin: 0; color: var(--text-color); }
        .profile-info p { margin: 5px 0 0; color: var(--text-muted); }
        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            background-color: #dbeafe;
            color: #1e40af;
            margin-top: 0.5rem;
        }
        .admin-links {
            margin-top: 2rem;
            padding: 20px;
            background-color: #f9fafb;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }
        .admin-links h3 { margin-top: 0; }
        .locked { opacity: 0.5; cursor: not-allowed; text-decoration: none; color: gray; pointer-events: none; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">Admin Panel</div>
            
            <nav style="flex: 1;">
                <a href="dashboard_admin.php" class="nav-link">
                    <ion-icon name="grid-outline"></ion-icon> Dashboard
                </a>

                <a href="landing_page.php" class="nav-link" target="_blank">
                    <ion-icon name="globe-outline"></ion-icon> View Landing Page
                </a>

                <?php if ($user['role'] === 'System Admin' || $user['role'] === 'Barangay Admin'): ?>
                <a href="resident_verification.php" class="nav-link">
                    <ion-icon name="people-outline"></ion-icon> Resident Verification
                </a>
                <a href="service_approvals.php" class="nav-link">
                    <ion-icon name="documents-outline"></ion-icon> E-Services
                </a>
                <?php
endif; ?>

                <?php if ($user['role'] === 'System Admin' || $user['role'] === 'MRF Admin'): ?>
                <a href="admin_mrf.php" class="nav-link">
                    <ion-icon name="trash-outline"></ion-icon> MRF Management
                </a>
                <?php
endif; ?>

                <a href="admin_public_announcements.php" class="nav-link">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>

                <?php if ($user['role'] === 'System Admin' || $user['role'] === 'Barangay Admin'): ?>
                <a href="admin_content_management.php" class="nav-link">
                    <ion-icon name="create-outline"></ion-icon> Content Management
                </a>
                <a href="user_accounts.php" class="nav-link">
                    <ion-icon name="person-circle-outline"></ion-icon> User Accounts
                </a>
                <?php
endif; ?>

                <a href="admin_system_updates.php" class="nav-link">
                    <ion-icon name="server-outline"></ion-icon> System Updates
                </a>
            </nav>

            <a href="logout.php" class="nav-link" style="margin-top: auto; color: rgba(255,255,255,0.7);">
                <ion-icon name="log-out-outline"></ion-icon> Sign Out
            </a>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="overlay"></div>

        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar admin-header">
                <!-- Hamburger Menu -->
                <button class="menu-toggle" id="menuToggle">
                    <ion-icon name="reorder-four-outline"></ion-icon>
                </button>

                <!-- Right Side Info -->
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div>
                        <span style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-right: 10px;">Welcome <strong><?php echo htmlspecialchars($user['role'] ?? 'Admin'); ?>, <?php echo htmlspecialchars($user['first_name'] ?? ''); ?></strong></span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="dropdown">
                        <button style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; position: relative;">
                            <ion-icon name="notifications-outline"></ion-icon>
                        </button>
                        <div class="dropdown-content">
                            <a href="#">No new notifications</a>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <div style="width: 40px; height: 40px; background: #84cc16; border-radius: 50%; color: white; display: flex; justify-content: center; align-items: center; font-weight: bold;">
                            <?php echo strtoupper(substr($user['first_name'] ?? 'A', 0, 1) . substr($user['last_name'] ?? 'D', 0, 1)); ?>
                        </div>
                        <div class="dropdown-content">
                            <a href="profile_admin.php">Profile Settings</a>
                            <a href="logout.php">Sign Out</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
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
                        <div class="role-badge">Role: <?php echo htmlspecialchars($user['role']); ?></div>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                </div>

                <?php if ($msg): ?>
                    <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        <?php echo $msg; ?>
                    </div>
                <?php
endif; ?>

                <!-- Admin Access Links -->
                <div class="admin-links">
                    <h3>Department Access</h3>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        
                        <!-- Barangay Access -->
                        <?php if ($user['role'] === 'System Admin' || $user['role'] === 'Barangay Admin'): ?>
                            <a href="admin_barangay.php" class="btn btn-primary">Access Barangay System</a>
                        <?php
else: ?>
                            <a href="#" class="btn btn-secondary locked">Barangay System (Locked)</a>
                        <?php
endif; ?>

                        <!-- MRF Access -->
                        <?php if ($user['role'] === 'System Admin' || $user['role'] === 'MRF Admin'): ?>
                            <a href="admin_mrf.php" class="btn btn-primary">Access MRF System</a>
                        <?php
else: ?>
                            <a href="#" class="btn btn-secondary locked">MRF System (Locked)</a>
                        <?php
endif; ?>

                    </div>
                </div>

                <hr style="margin: 2rem 0; border: 0; border-top: 1px solid var(--border-color);">

                <?php
$isSystemAdmin = ($user['role'] === 'System Admin');
?>

                <h3 style="display: flex; justify-content: space-between; align-items: center;">
                    Edit Profile
                    <?php if (!$isSystemAdmin): ?>
                        <span style="font-size: 0.8rem; font-weight: normal; color: var(--text-muted); background: #f3f4f6; padding: 5px 10px; border-radius: 4px;">
                            View Only Mode
                        </span>
                    <?php
endif; ?>
                </h3>

                <?php if (!$isSystemAdmin): ?>
                    <div class="alert-info" style="background-color: #eff6ff; color: #1e40af; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                        <ion-icon name="information-circle"></ion-icon> 
                        Your profile information is managed by the System Administrator. <br>
                        To request changes, please submitting a <a href="service_success.php" style="font-weight: 600; color: #1e40af; text-decoration: underline;">Profile Update Request</a>.
                    </div>
                <?php
endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Role (Read-Only)</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['role']); ?>" disabled style="background-color: #e5e7eb; cursor: not-allowed;">
                            </div>
                        </div>
                    </div>

                    <!-- Profile Picture Upload (Available to All) -->
                    <div style="background: #f9fafb; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px dashed #d1d5db;">
                        <h4 style="margin: 0 0 15px 0;">Update Profile Picture</h4>
                        <div class="form-group">
                            <label class="form-label">Upload New Photo</label>
                            <input type="file" class="form-control" name="profile_pic" accept="image/*">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                    <?php echo $isSystemAdmin ? 'required' : 'readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;"'; ?>>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Middle Name</label>
                                <input type="text" class="form-control" name="middle_name" value="<?php echo htmlspecialchars($user['middle_name'] ?? ''); ?>"
                                    <?php echo $isSystemAdmin ? '' : 'readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;"'; ?>>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" 
                                    <?php echo $isSystemAdmin ? 'required' : 'readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;"'; ?>>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" 
                            <?php echo $isSystemAdmin ? 'required' : 'readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;"'; ?>>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                            <?php echo $isSystemAdmin ? 'required' : 'readonly style="background-color: #e5e7eb; color: #6b7280; cursor: not-allowed;"'; ?>>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- Logout is now in sidebar -->
                </form>
            </div>
        </div>
    </div>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        const overlay = document.getElementById('overlay');

        // Initialize state from localStorage
        const sidebarState = localStorage.getItem('sidebarState');
        if (sidebarState === 'collapsed') {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('sidebar-collapsed');
        }

        function toggleMenu() {
            const isCollapsed = sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('sidebar-collapsed');
            
            // Save state
            localStorage.setItem('sidebarState', isCollapsed ? 'collapsed' : 'open');
            
            // Mobile handling
            if (window.innerWidth <= 1024) {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('active');
            }
        }

        menuToggle.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);

        // Responsive adjustment on resize
        window.addEventListener('resize', () => {
            if (window.innerWidth > 1024) {
                overlay.classList.remove('active');
                sidebar.classList.remove('open');
            }
        });
    </script>
</body>
</html>
