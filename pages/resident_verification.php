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

// Handle Approval/Rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['user_id'])) {
    $targetId = $_POST['user_id'];
    $action = $_POST['action'];

    if (isset($_SESSION['users'])) {
        foreach ($_SESSION['users'] as &$u) {
            if ($u['id'] == $targetId) {
                if ($action === 'approve') {
                    $u['status'] = 'Verified';
                    $u['is_verified'] = true;
                    $_SESSION['success_message'] = "User {$u['first_name']} {$u['last_name']} has been verified.";
                }
                elseif ($action === 'reject') {
                    $u['status'] = 'Rejected';
                    $u['is_verified'] = false;
                    $_SESSION['success_message'] = "User {$u['first_name']} {$u['last_name']} registration was rejected.";
                }
                break;
            }
        }
    }
    header("Location: resident_verification.php");
    exit();
}

// Fetch Unverified Users from Session
$pendingUsers = [];
if (isset($_SESSION['users'])) {
    foreach ($_SESSION['users'] as $u) {
        if (isset($u['role']) && $u['role'] === 'user' && ($u['status'] ?? '') === 'Unverified') {
            $pendingUsers[] = [
                'id' => $u['id'],
                'name' => ($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? ''),
                'email' => $u['email'] ?? 'N/A',
                'date' => date('Y-m-d'), // Assume current date for simulation
                'status' => $u['status']
            ];
        }
    }
}

// Fallback if empty (for UI demo purposes if no one registered yet)
if (empty($pendingUsers)) {
    $pendingUsers = [
        ['id' => '101', 'name' => 'Juan Dela Cruz (Demo)', 'email' => 'juan@example.com', 'date' => '2024-10-25', 'status' => 'Unverified'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Verification - Admin Panel</title>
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
                <a href="resident_verification.php" class="nav-link active">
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
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">3</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>New Resident</strong><br><span style="font-size:0.8rem; color:gray;">Juan Dela Cruz submitted requirements.</span></a>
                            <a href="#"><strong>Verification</strong><br><span style="font-size:0.8rem; color:gray;">2 residents pending review.</span></a>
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
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div style="background-color: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 10px;">
                        <ion-icon name="checkmark-circle" style="font-size: 1.25rem;"></ion-icon>
                        <?php
    echo $_SESSION['success_message'];
    unset($_SESSION['success_message']);
?>
                    </div>
                <?php
endif; ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 15px;">Name</th>
                            <th style="padding: 15px;">Email</th>
                            <th style="padding: 15px;">Date Registered</th>
                            <th style="padding: 15px;">Status</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendingUsers)): ?>
                        <tr>
                            <td colspan="5" style="padding: 30px; text-align: center; color: var(--text-muted);">No pending verification requests.</td>
                        </tr>
                        <?php
else: ?>
                            <?php foreach ($pendingUsers as $u): ?>
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <td style="padding: 15px; font-weight: 500;"><?php echo htmlspecialchars($u['name']); ?></td>
                                <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($u['date']); ?></td>
                                <td style="padding: 15px;"><span style="background: #fef3c7; color: #d97706; padding: 5px 10px; border-radius: 15px; font-size: 0.85rem;">Unverified</span></td>
                                 <td style="padding: 15px;">
                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        <button class="btn btn-secondary" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="viewInfo('<?php echo addslashes($u['name']); ?>', '<?php echo addslashes($u['email']); ?>', '<?php echo $u['date']; ?>')">
                                            <ion-icon name="information-circle-outline"></ion-icon> View
                                        </button>
                                        <button class="btn btn-primary" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="processAction('<?php echo $u['id']; ?>', 'approve', '<?php echo addslashes($u['name']); ?>')">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon> Accept
                                        </button>
                                        <button class="btn" style="border: 1px solid #ef4444; color: #ef4444; background: none; font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick="processAction('<?php echo $u['id']; ?>', 'reject', '<?php echo addslashes($u['name']); ?>')">
                                            <ion-icon name="close-circle-outline"></ion-icon> Reject
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php
    endforeach; ?>
                        <?php
endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- View Details Modal (Hidden by Default) -->
            <div id="detailsModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 3000; justify-content: center; align-items: center;">
                <div class="card" style="width: 90%; max-width: 500px; position: relative;">
                    <h3 id="modalTitle" style="margin-top: 0; color: var(--primary-color);">Resident Details</h3>
                    <div id="modalContent" style="margin-bottom: 20px; line-height: 1.6;">
                        <!-- Content via JS -->
                    </div>
                    <div style="text-align: right;">
                        <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                    </div>
                </div>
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
        function viewInfo(name, email, date) {
            const modal = document.getElementById('detailsModal');
            const content = document.getElementById('modalContent');
            
            content.innerHTML = `
                <p><strong>Full Name:</strong> ${name}</p>
                <p><strong>Email Address:</strong> ${email}</p>
                <p><strong>Registration Date:</strong> ${date}</p>
                <p><strong>Status:</strong> Pending Verification</p>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                <p style="font-size: 0.9rem; color: #666;">This resident has submitted all required documents for review. Please verify the credentials before accepting the account.</p>
            `;
            
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        function processAction(id, action, name) {
            const verb = action === 'approve' ? 'ACCEPT' : 'REJECT';
            if(confirm(`Are you sure you want to ${verb} ${name}'s account creation?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="user_id" value="${id}">
                    <input type="hidden" name="action" value="${action}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
