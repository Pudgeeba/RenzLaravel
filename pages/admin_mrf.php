<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['logged_in_user'];

// RBAC Check for MRF (Allow System Admin too)
if ($admin['role'] !== 'MRF Admin' && $admin['role'] !== 'System Admin') {
    echo "Access Denied. You do not have permission to view this page.";
    exit();
}

$transactions = [
    ['type' => 'Plastic', 'weight' => '50kg', 'date' => '2024-10-21', 'revenue' => 'P500'],
    ['type' => 'Paper', 'weight' => '30kg', 'date' => '2024-10-20', 'revenue' => 'P150'],
    ['type' => 'Metal', 'weight' => '100kg', 'date' => '2024-10-19', 'revenue' => 'P800'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MRF Management - Admin Panel</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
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
                <a href="admin_mrf.php" class="nav-link active">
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
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">1</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>Low Inventory</strong><br><span style="font-size:0.8rem; color:gray;">Zone 3 capacity reached.</span></a>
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

            <!-- Module Cards for Department Access -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; margin-bottom: 40px;">
                <!-- Public Announcements Card -->
                <a href="admin_public_announcements.php" class="card" style="text-decoration: none; color: inherit; transition: transform 0.2s; padding: 30px; display: flex; align-items: center; gap: 20px;">
                    <div style="background: #dcfce7; color: #15803d; width: 60px; height: 60px; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 2rem;">
                        <ion-icon name="megaphone"></ion-icon>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1.25rem;">Public Announcements</h3>
                        <p style="margin: 5px 0 0; color: var(--text-muted);">Manage advisories for residents</p>
                    </div>
                </a>

                <!-- MRF Operations Card (Internal Anchor or Separate Page) -->
                 <div class="card" style="padding: 30px; display: flex; align-items: center; gap: 20px;">
                    <div style="background: #fce7f3; color: #db2777; width: 60px; height: 60px; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 2rem;">
                        <ion-icon name="trash"></ion-icon>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 1.25rem;">MRF Operations</h3>
                        <p style="margin: 5px 0 0; color: var(--text-muted);">Waste collection & revenue data</p>
                    </div>
                </div>
            </div>

            <h3 style="color: var(--text-muted); border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 20px;">Operational Overview</h3>

            <!-- Stats Grid - Clickable for Extended Info -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <div class="card" style="padding: 20px; cursor: pointer; transition: transform 0.2s;" onclick="showExtendedInfo('Daily Collection', 'Plastic: 20kg\nPaper: 10kg\nMetal: 5kg')">
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Today</p>
                    <h2 style="margin: 10px 0; color: var(--primary-color);">P 1,250</h2>
                </div>
                <!-- ... other stats ... -->
                <div class="card" style="padding: 20px; cursor: pointer; transition: transform 0.2s;" onclick="showExtendedInfo('Weekly Summary', 'Total Revenue: P8,450\nTop Contributors: John Doe, Jane Smith')">
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">This Week</p>
                    <h2 style="margin: 10px 0; color: #059669;">P 8,450</h2>
                </div>
                <div class="card" style="padding: 20px; cursor: pointer; transition: transform 0.2s;" onclick="showExtendedInfo('Monthly Report', 'Goal: P50,000\nProgress: 91%')">
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">This Month</p>
                    <h2 style="margin: 10px 0; color: #0891b2;">P 45,500</h2>
                </div>
                <div class="card" style="padding: 20px; cursor: pointer; transition: transform 0.2s;" onclick="showExtendedInfo('Total Volume', 'Plastic: 1200kg\nOrganic: 3000kg\nRecyclable: 1040kg')">
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Total Collected</p>
                    <h2 style="margin: 10px 0; color: #d97706;">5,240 kg</h2>
                </div>
            </div>

            <!-- Extended Info Modal (Hidden by default) -->
            <script>
                function showExtendedInfo(title, details) {
                    alert('Extended Information: ' + title + '\n\n' + details + '\n\n(Edit/More Details would load here)');
                }
            </script>

            <div style="display: flex; gap: 15px; margin-bottom: 30px;">
                <button class="btn btn-primary" style="background-color: #0d9488;" onclick="addWasteData()">
                    <ion-icon name="add-circle-outline"></ion-icon>
                    Add Waste Data
                </button>
                <button class="btn btn-primary" style="background-color: #84cc16;" onclick="addFarmingData()">
                    <ion-icon name="leaf-outline"></ion-icon>
                    Add Urban Farming Data
                </button>
            </div>

            <div class="card">
                <h3 style="margin-top: 0; margin-bottom: 20px;">Transaction History</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 15px;">Type</th>
                            <th style="padding: 15px;">Weight</th>
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px;">Revenue</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $t): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 15px; font-weight: 500;"><?php echo htmlspecialchars($t['type']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($t['weight']); ?></td>
                            <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($t['date']); ?></td>
                            <td style="padding: 15px; font-weight: 600; color: var(--text-color);"><?php echo htmlspecialchars($t['revenue']); ?></td>
                             <td style="padding: 15px;">
                                 <button class="btn" style="border: 1px solid #ef4444; color: #ef4444; font-size: 0.75rem; min-height: 36px; padding: 0 12px; background: none;" onclick="removeTransaction('<?php echo $t['type']; ?>')">
                                    <ion-icon name="trash-outline"></ion-icon> Remove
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

        function showExtendedInfo(title, info) {
            alert(title + ": " + info);
        }

        function addWasteData() {
            const data = prompt("Enter Waste Type and Weight (e.g., Plastic - 50kg):");
            if (data) {
                alert(`SUCCESS: Added waste data: ${data}`);
            }
        }

        function addFarmingData() {
            const data = prompt("Enter Urban Farming Data (e.g., Harvested Lettuce - 10kg):");
            if (data) {
                alert(`SUCCESS: Added farming data: ${data}`);
            }
        }

        function removeTransaction(type) {
            if(confirm(`Are you sure you want to REMOVE the ${type} transaction?`)) {
                alert(`REMOVED: ${type} record deleted successfully.`);
            }
        }
    </script>
</body>
</html>
