<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user']; // Fix undefined variable warning

// Simulated Widgets Data
$stats = [
    'users' => '1,248',
    'pending' => '15',
    'services' => '4',
    'revenue' => 'P45,500'
];

// Announcements Data Fetching
$announcements = [];
$jsonFile = __DIR__ . '/../data/announcements.json';
if (file_exists($jsonFile)) {
    $announcements = json_decode(file_get_contents($jsonFile), true) ?? [];
}

$totalPublicAnnouncements = 0;
foreach ($announcements as $a) {
    if ($a['status'] === 'Published') {
        $totalPublicAnnouncements++;
    }
}

$latestAnnouncement = null;
if (!empty($announcements)) {
    // Announcements are unshifted (newest at index 0)
    $latestAnnouncement = $announcements[0];
}

function timeAgo($dateStr)
{
    if (!$dateStr)
        return 'Unknown time';

    $timestamp = strtotime($dateStr);
    $now = time();
    $diff = $now - $timestamp;

    if ($diff < 0) {
        // If future date (likely the event date), show the date itself or "Upcoming"
        return date('M j, Y', $timestamp);
    }

    if ($diff < 60)
        return 'Just now';
    if ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins == 1 ? '1 minute ago' : $mins . ' minutes ago';
    }
    if ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours == 1 ? '1 hour ago' : $hours . ' hours ago';
    }
    if ($diff < 172800)
        return 'Yesterday';

    $days = floor($diff / 86400);
    if ($days < 7)
        return $days . ' days ago';

    return date('M j, Y', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .widget-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .widget-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s;
        }
        .widget-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .widget-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .widget-info h3 { margin: 0; font-size: 1.5rem; color: var(--text-color); }
        .widget-info p { margin: 0; font-size: 0.85rem; color: var(--text-muted); }
        
        .alert-card {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 30px; /* matched to other card margin */
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            border: 1px solid transparent;
            transition: all 0.2s;
        }
        .alert-card ion-icon {
            font-size: 1.5rem;
            margin-top: -2px;
        }
        .alert-card:hover {
            transform: translateX(4px);
        }
        .alert-danger { 
            background-color: #fef2f2; 
            color: #991b1b; 
            border-left: 5px solid #ef4444;
            border-color: #fee2e2;
        }
        .alert-success { 
            background-color: #f0fdf4; 
            color: #166534; 
            border-left: 5px solid #22c55e;
            border-color: #dcfce7;
        }
        .alert-info { 
            background-color: #eff6ff; 
            color: #1e40af; 
            border-left: 5px solid #3b82f6;
            border-color: #dbeafe;
        }

    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">Admin Panel</div>
            
            <nav style="flex: 1;">
                <a href="dashboard_admin.php" class="nav-link active">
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
                        <span style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-right: 10px;">Welcome <strong><?php echo htmlspecialchars($user['role'] ?? 'Admin'); ?>, <?php echo htmlspecialchars($user['first_name'] ?? ''); ?></strong></span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="dropdown">
                        <button style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; position: relative;">
                            <ion-icon name="notifications-outline"></ion-icon>
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">2</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>New Resident</strong><br><span style="font-size:0.8rem; color:gray;">Juan Dela Cruz submitted requirements.</span></a>
                            <a href="#"><strong>System Update</strong><br><span style="font-size:0.8rem; color:gray;">Patch v2.1 deployed.</span></a>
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

            <h3 style="margin-bottom: 20px;">Dashboard Overview</h3>

            <!-- Interactive Widgets -->
            <div class="widget-grid">
                <?php if ($user['role'] === 'System Admin' || $user['role'] === 'Barangay Admin'): ?>
                <a href="user_accounts.php" class="widget-card">
                    <div class="widget-icon" style="background: #e0f2fe; color: #0284c7;">
                        <ion-icon name="people"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3><?php echo $stats['users']; ?></h3>
                        <p>Registered Users</p>
                    </div>
                </a>

                <a href="resident_verification.php" class="widget-card">
                    <div class="widget-icon" style="background: #ffedd5; color: #ea580c;">
                        <ion-icon name="shield-checkmark"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3><?php echo $stats['pending']; ?></h3>
                        <p>Pending Verification</p>
                    </div>
                </a>

                <a href="service_approvals.php" class="widget-card">
                    <div class="widget-icon" style="background: #f3e8ff; color: #9333ea;">
                        <ion-icon name="document-text"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3><?php echo $stats['services']; ?></h3>
                        <p>Active E-Services</p>
                    </div>
                </a>
                <?php
endif; ?>

                <?php if ($user['role'] === 'System Admin' || $user['role'] === 'MRF Admin'): ?>
                <a href="admin_mrf.php" class="widget-card">
                    <div class="widget-icon" style="background: #fce7f3; color: #db2777;">
                        <ion-icon name="cash"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3><?php echo $stats['revenue']; ?></h3>
                        <p>MRF Revenue (Mo)</p>
                    </div>
                </a>
                <?php
endif; ?>

                <!-- Public Announcements Widget (Accessible to ALL Admins) -->
                <a href="admin_public_announcements.php" class="widget-card">
                    <div class="widget-icon" style="background: #dcfce7; color: #15803d;">
                        <ion-icon name="megaphone"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3>Public</h3>
                        <p>Announcements</p>
                    </div>
                </a>

                 <?php if ($user['role'] === 'System Admin' || $user['role'] === 'Barangay Admin'): ?>
                <a href="admin_content_management.php" class="widget-card">
                    <div class="widget-icon" style="background: #f3f4f6; color: #374151;">
                        <ion-icon name="create"></ion-icon>
                    </div>
                    <div class="widget-info">
                        <h3>CMS</h3>
                        <p>Edit Content</p>
                    </div>
                </a>
                <?php
endif; ?>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
                <!-- System Alerts -->
                <div class="card">
                    <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                        <ion-icon name="notifications" style="color: #f59e0b;"></ion-icon>
                        Recent System Alerts
                    </h4>
                    <div class="alert-card alert-danger">
                        <ion-icon name="warning"></ion-icon>
                        <div>
                            <strong style="display: block; margin-bottom: 4px;">High Waste Volume Alert</strong>
                            <span style="color: #b91c1c; opacity: 0.8;">MRF Zone 3 capacity at 90%. Immediate clearing recommended.</span>
                        </div>
                    </div>
                    <div class="alert-card alert-success">
                        <ion-icon name="checkmark-circle"></ion-icon>
                        <div>
                            <strong style="display: block; margin-bottom: 4px;">System Update Complete</strong>
                            <span style="color: #15803d; opacity: 0.8;">Patch v2.2 successfully deployed. Dashboard data is now synchronized.</span>
                        </div>
                    </div>
                </div>

                <!-- Announcements Summary -->
                <div class="card">
                    <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                        <ion-icon name="megaphone" style="color: var(--primary-color);"></ion-icon>
                        Announcements Summary
                    </h4>
                    <div style="display: flex; justify-content: space-between; align-items: center; background: #f9fafb; padding: 20px; border-radius: 12px; border: 1px solid #f3f4f6;">
                        <div>
                            <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.025em; font-weight: 600;">Total Published</p>
                            <h2 style="margin: 5px 0 0; color: var(--primary-color); font-size: 2.25rem;"><?php echo $totalPublicAnnouncements; ?></h2>
                        </div>
                        <div style="text-align: right; border-left: 1px solid #e5e7eb; padding-left: 20px;">
                            <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">LATEST POST</p>
                            <?php if ($latestAnnouncement): ?>
                                <strong style="display: block; margin: 5px 0; color: var(--text-color); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px;">
                                    <?php echo htmlspecialchars($latestAnnouncement['title']); ?>
                                </strong>
                                <span style="font-size: 0.85rem; color: #84cc16; font-weight: 500; display: flex; align-items: center; justify-content: flex-end; gap: 4px;">
                                    <ion-icon name="time-outline"></ion-icon>
                                    <?php
    $postedAt = $latestAnnouncement['created_at'] ?? $latestAnnouncement['date'];
    echo timeAgo($postedAt);
?>
                                </span>
                            <?php
else: ?>
                                <span style="color: var(--text-muted);">No announcements</span>
                            <?php
endif; ?>
                        </div>
                    </div>
                    <a href="admin_public_announcements.php" style="display: block; text-align: center; margin-top: 20px; color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                        Manage all announcements <ion-icon name="arrow-forward-outline" style="vertical-align: middle;"></ion-icon>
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
