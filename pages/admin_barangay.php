<?php
session_start();

// 1. Check if logged in as Admin
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];

// 2. Access Control: System Admin and Barangay Admin ONLY
$allowed_roles = ['System Admin', 'Barangay Admin'];
if (!in_array($user['role'], $allowed_roles)) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have permission to access the Barangay System.</p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Portal Access - Admin Panel</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .portal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        .portal-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border: 1px solid #f3f4f6;
        }
        .portal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
            border-color: var(--primary-color);
        }
        .portal-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--primary-color);
            background: #ecfdf5;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .portal-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-color);
        }
        .portal-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
        }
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

            <div class="card" style="margin-bottom: 30px; text-align: center; padding: 40px;">
                <h1 style="margin: 0; color: var(--text-color);">Department Access: Barangay System</h1>
                <p style="color: var(--text-muted); margin-top: 10px;">Select a module to manage content, services, and resident interfaces.</p>
            </div>

            <div class="portal-grid">
                
                <!-- Website Content -->
                <a href="admin_content_management.php" class="portal-card">
                    <div class="portal-icon" style="color: #2563eb; background: #eff6ff;">
                        <ion-icon name="globe-outline"></ion-icon>
                    </div>
                    <div class="portal-title">Website Content</div>
                    <div class="portal-desc">Edit "About Us" and "Contact Us" pages visible to residents.</div>
                </a>

                <!-- Announcements -->
                <a href="admin_public_announcements.php" class="portal-card">
                    <div class="portal-icon" style="color: #dc2626; background: #fef2f2;">
                        <ion-icon name="megaphone-outline"></ion-icon>
                    </div>
                    <div class="portal-title">Announcements</div>
                    <div class="portal-desc">Manage public advisories. Target specific groups (Senior, PWD).</div>
                </a>

                <!-- E-Services Management -->
                <!-- Currently links to Approvals, but request implies "Enable/Disable". 
                     For simulation, we link to a placeholder or the Approval page with a note. 
                     Let's create a simulated toggle action later. For now, link to E-Services. -->
                <a href="service_approvals.php" class="portal-card">
                    <div class="portal-icon" style="color: #9333ea; background: #faf5ff;">
                        <ion-icon name="briefcase-outline"></ion-icon>
                    </div>
                    <div class="portal-title">E-Services Manager</div>
                    <div class="portal-desc">Enable/Disable services and manage approvals.</div>
                </a>

                <!-- MRF Home Page -->
                <!-- Request: "update the home(named MRF) page... make it display as cards". 
                     This implies editing the MRF content residents see. -->
                <a href="admin_mrf.php" class="portal-card">
                    <div class="portal-icon" style="color: #16a34a; background: #f0fdf4;">
                        <ion-icon name="leaf-outline"></ion-icon>
                    </div>
                    <div class="portal-title">MRF Home Page</div>
                    <div class="portal-desc">Update MRF content and view operations.</div>
                </a>

                <!-- Resident Parts -->
                <a href="user_accounts.php" class="portal-card">
                    <div class="portal-icon" style="color: #d97706; background: #fffbeb;">
                        <ion-icon name="people-circle-outline"></ion-icon>
                    </div>
                    <div class="portal-title">Resident Profiles</div>
                    <div class="portal-desc">View and edit resident details and parts.</div>
                </a>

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
