<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['logged_in_user'];

if ($admin['role'] !== 'System Admin') {
    die("<h3>Access Denied. Only System Admin can view this page.</h3><a href='dashboard_admin.php'>Back to Dashboard</a>");
}

// Simulated Internal Updates
$updates = [
    ['id' => 101, 'title' => 'System Maintenance Scheduled', 'date' => 'Oct 25, 2024', 'category' => 'Infrastructure', 'status' => 'Scheduled'],
    ['id' => 102, 'title' => 'Database Backup Completed', 'date' => 'Oct 24, 2024', 'category' => 'Security', 'status' => 'Completed'],
    ['id' => 103, 'title' => 'New MRF Policy Implementation', 'date' => 'Oct 20, 2024', 'category' => 'Policy', 'status' => 'Active'],
    ['id' => 104, 'title' => 'Patch v2.1 Deployed', 'date' => 'Oct 15, 2024', 'category' => 'Software', 'status' => 'Deployed'],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Updates - Admin Panel</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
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

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'Barangay Admin'): ?>
                <a href="resident_verification.php" class="nav-link">
                    <ion-icon name="people-outline"></ion-icon> Resident Verification
                </a>
                <a href="service_approvals.php" class="nav-link">
                    <ion-icon name="documents-outline"></ion-icon> E-Services
                </a>
                <?php
endif; ?>

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'MRF Admin'): ?>
                <a href="admin_mrf.php" class="nav-link">
                    <ion-icon name="trash-outline"></ion-icon> MRF Management
                </a>
                <?php
endif; ?>

                <a href="admin_public_announcements.php" class="nav-link">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'Barangay Admin'): ?>
                <a href="admin_content_management.php" class="nav-link">
                    <ion-icon name="create-outline"></ion-icon> Content Management
                </a>
                <a href="user_accounts.php" class="nav-link">
                    <ion-icon name="person-circle-outline"></ion-icon> User Accounts
                </a>
                <?php
endif; ?>

                <a href="admin_system_updates.php" class="nav-link active">
                    <ion-icon name="server-outline"></ion-icon> System Updates
                </a>
            </nav>

            <a href="logout.php" class="nav-link" style="margin-top: auto; color: rgba(255,255,255,0.7);">
                <ion-icon name="log-out-outline"></ion-icon> Sign Out
            </a>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="overlay"></div>

        <!-- Main Content -->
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
                        <span style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-right: 10px;">Welcome <strong><?php echo htmlspecialchars($admin['role'] ?? 'Admin'); ?>, <?php echo htmlspecialchars($admin['first_name'] ?? ''); ?></strong></span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="dropdown">
                        <button style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; position: relative;">
                            <ion-icon name="notifications-outline"></ion-icon>
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">2</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>System Update</strong><br><span style="font-size:0.8rem; color:gray;">Patch v2.2 successfully deployed.</span></a>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <div style="width: 40px; height: 40px; background: #84cc16; border-radius: 50%; color: white; display: flex; justify-content: center; align-items: center; font-weight: bold;">
                            <?php echo strtoupper(substr($admin['first_name'] ?? 'A', 0, 1) . substr($admin['last_name'] ?? 'D', 0, 1)); ?>
                        </div>
                        <div class="dropdown-content">
                            <a href="profile_admin.php">Profile Settings</a>
                            <a href="logout.php">Sign Out</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toolbar -->
            <div style="display: flex; justify-content: space-between; align-items: stretch; gap: 20px; margin-bottom: 20px;">
                <a href="dashboard_admin.php" class="btn btn-secondary" style="text-decoration: none;">
                    <ion-icon name="arrow-back-outline"></ion-icon> Back to Dashboard
                </a>
                <button class="btn btn-primary" onclick="alert('Simulated: Post New System Update')">
                    <ion-icon name="add-outline"></ion-icon> New Update Entry
                </button>
            </div>

            <div class="card">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 15px;">Update Title</th>
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px;">Category</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($updates as $u): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 15px; font-weight: 500;"><?php echo htmlspecialchars($u['title']); ?></td>
                            <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($u['date']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($u['category']); ?></td>
                            <td style="padding: 15px;">
                                <span style="background: #e0f2fe; color: #0369a1; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;"><?php echo htmlspecialchars($u['status']); ?></span>
                            </td>
                            <td style="padding: 15px;">
                                 <button class="btn btn-secondary" style="padding: 8px 0; font-size: 0.75rem; width: 90px; display: inline-flex; align-items: center; justify-content: center; gap: 4px; margin: 0;" onclick="alert('Simulated: View <?php echo $u['id']; ?>')">
                                    <ion-icon name="eye-outline"></ion-icon> View
                                </button>
                            </td>
                        </tr>
                        <?php
endforeach; ?>
                    </tbody>
                </table>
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
