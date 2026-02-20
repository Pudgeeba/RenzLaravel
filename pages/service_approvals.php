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

// Simulated Service Requests
$requests = [
    ['id' => 'REQ-001', 'user' => 'Juan Dela Cruz', 'service' => 'Barangay Clearance', 'date' => '2024-10-27', 'status' => 'Pending'],
    ['id' => 'REQ-002', 'user' => 'Maria Clara', 'service' => 'Business Permit', 'date' => '2024-10-27', 'status' => 'Pending'],
    ['id' => 'REQ-003', 'user' => 'Andres Bonifacio', 'service' => 'Indigency Certificate', 'date' => '2024-10-26', 'status' => 'Pending'],
    ['id' => 'REQ-004', 'user' => 'Emilio Aguinaldo', 'service' => 'Barangay ID', 'date' => '2024-10-25', 'status' => 'Approved'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Services Approval - Admin Panel</title>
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
                <a href="service_approvals.php" class="nav-link active">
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
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">3</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>New Request</strong><br><span style="font-size:0.8rem; color:gray;">Certificate of Residency request.</span></a>
                            <a href="#"><strong>Urgent Task</strong><br><span style="font-size:0.8rem; color:gray;">2 approvals pending.</span></a>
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
                            <th style="padding: 15px;">Ref ID</th>
                            <th style="padding: 15px;">Resident</th>
                            <th style="padding: 15px;">Service Type</th>
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $r): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 15px; font-weight: 500; color: var(--primary-color);"><?php echo htmlspecialchars($r['id']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($r['user']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($r['service']); ?></td>
                            <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($r['date']); ?></td>
                            <td style="padding: 15px;">
                                <?php if ($r['status'] == 'Pending'): ?>
                                    <span style="background: #fef3c7; color: #d97706; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;">Pending</span>
                                <?php
    else: ?>
                                    <span style="background: #d1fae5; color: #059669; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;">Approved</span>
                                <?php
    endif; ?>
                            </td>
                             <td style="padding: 15px;">
                                 <div style="display: flex; gap: 8px; align-items: center;">
                                    <?php if ($r['status'] == 'Pending'): ?>
                                        <button class="btn btn-primary" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="approveRequest('<?php echo htmlspecialchars($r['id']); ?>', '<?php echo htmlspecialchars($r['user']); ?>')">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon> Approve
                                        </button>
                                    <?php
    else: ?>
                                        <button disabled class="btn" style="background: #f3f4f6; border: 1px solid #d1d5db; color: #9ca3af; font-size: 0.75rem; min-height: 36px; padding: 0 12px; cursor: not-allowed;">
                                            <ion-icon name="checkmark-done-circle-outline"></ion-icon> Done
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
        function approveRequest(id, resident) {
            if(confirm(`Are you sure you want to APPROVE request ${id} and NOTIFY ${resident}?`)) {
                alert(`SUCCESS: Request ${id} approved.\nNOTIFICATION SENT: "${resident}, your request for Barangay Clearance has been processed and is ready for pickup."`);
            }
        }
    </script>
</body>
</html>
