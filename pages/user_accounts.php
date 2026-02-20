<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];
if ($user['role'] === 'MRF Admin') {
    die("<h3>Access Denied. You do not have permission to view this page.</h3><a href='dashboard_admin.php'>Back to Dashboard</a>");
}

// Simulated User Database
$users = [
    ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'Resident', 'status' => 'Active'],
    ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'role' => 'Resident', 'status' => 'Active'],
    ['id' => 3, 'name' => 'Admin User', 'email' => 'admin@example.com', 'role' => 'System Admin', 'status' => 'Active'],
    ['id' => 4, 'name' => 'Inactive User', 'email' => 'inactive@example.com', 'role' => 'Resident', 'status' => 'Inactive'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Accounts - Admin Panel</title>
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
                <a href="user_accounts.php" class="nav-link active">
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

            <!-- Content -->
            <div class="card">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 15px;">ID</th>
                            <th style="padding: 15px;">Name</th>
                            <th style="padding: 15px;">Email</th>
                            <th style="padding: 15px;">Role</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 15px; color: var(--text-muted);">#<?php echo $u['id']; ?></td>
                            <td style="padding: 15px; font-weight: 500;"><?php echo htmlspecialchars($u['name']); ?></td>
                            <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($u['role']); ?></td>
                            <td style="padding: 15px;">
                                <?php if ($u['status'] == 'Active'): ?>
                                    <span style="background: #d1fae5; color: #059669; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;">Active</span>
                                <?php
    else: ?>
                                    <span style="background: #f3f4f6; color: #6b7280; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;">Inactive</span>
                                <?php
    endif; ?>
                            </td>
                              <td style="padding: 15px;">
                                 <div style="display: flex; gap: 10px; align-items: center;">
                                    <button class="btn btn-secondary" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="alert('Simulated: Edit Modal for <?php echo $u['name']; ?>')">
                                        <ion-icon name="create-outline"></ion-icon> Edit
                                    </button>
                                    <?php if ($u['status'] == 'Active'): ?>
                                        <button class="btn" style="border: 1px solid #ef4444; color: #ef4444; background: none; font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="toggleAccount('<?php echo $u['name']; ?>', 'Disable')">
                                            <ion-icon name="ban-outline"></ion-icon> Disable
                                        </button>
                                    <?php
    else: ?>
                                        <button class="btn" style="border: 1px solid #10b981; color: #10b981; background: none; font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="toggleAccount('<?php echo $u['name']; ?>', 'Activate')">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon> Activate
                                        </button>
                                    <?php
    endif; ?>
                                </div>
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
        function toggleAccount(name, action) {
            const confirmMsg = action === 'Activate' 
                ? `Are you sure you want to ACTIVATE ${name}'s account?` 
                : `Are you sure you want to DISABLE ${name}'s account?`;
            
            if(confirm(confirmMsg)) {
                alert(`SUCCESS: ${name}'s account has been ${action === 'Activate' ? 'ACTIVATED' : 'DISABLED'}.`);
            }
        }
    </script>
</body>
</html>
