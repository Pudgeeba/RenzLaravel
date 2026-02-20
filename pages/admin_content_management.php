<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];
// Permission Check: Only System Admin and Barangay Admin
if ($user['role'] === 'MRF Admin') {
    echo "<h1>Access Denied</h1><a href='dashboard_admin.php'>Back to Dashboard</a>";
    exit();
}

$jsonFile = __DIR__ . '/../data/content.json';
$msg = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newData = [
        'about_us' => [
            'history' => $_POST['history'],
            'mission' => $_POST['mission'],
            'vision' => $_POST['vision']
        ],
        'contact_us' => [
            'address' => $_POST['address'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'hours' => $_POST['hours']
        ]
    ];

    file_put_contents($jsonFile, json_encode($newData, JSON_PRETTY_PRINT));
    $msg = "Content updated successfully!";
}

// Read Data
$content = [];
if (file_exists($jsonFile)) {
    $content = json_decode(file_get_contents($jsonFile), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Management - Admin Panel</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <style>
        .settings-container { max-width: 900px; margin: 0 auto; }
        .editor-container { height: 200px; background: white; margin-bottom: 20px; border-radius: 0 0 8px 8px; }
        .ql-toolbar.ql-snow { border-radius: 8px 8px 0 0; background: #f9fafb; border-color: #e5e7eb; }
        .ql-container.ql-snow { border-color: #e5e7eb; border-radius: 0 0 8px 8px; font-family: inherit; font-size: 1rem; }
        .settings-section-title { font-size: 1.25rem; font-weight: 700; color: var(--primary-color); margin: 30px 0 15px 0; display: flex; align-items: center; gap: 10px; }
        .settings-card { background: white; border: 1px solid #e5e7eb; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .field-label { display: block; font-weight: 600; color: #374151; margin-bottom: 8px; font-size: 0.9rem; }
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
                <a href="admin_content_management.php" class="nav-link active">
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

            <div style="margin-top: 20px;">
                <p style="margin: 0; color: var(--text-muted);">Edit 'About Us' and 'Contact Us' pages</p>
            </div>

            <?php if ($msg): ?>
                <div style="background-color: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?php echo $msg; ?>
                </div>
            <?php
endif; ?>

            <form method="POST" id="contentForm" class="settings-container">
                <div class="settings-section-title">
                    <ion-icon name="information-circle"></ion-icon> About Us Section
                </div>
                <div class="settings-card">
                    <div class="form-group">
                        <label class="field-label">Our History</label>
                        <div id="historyEditor" class="editor-container"><?php echo $content['about_us']['history'] ?? ''; ?></div>
                        <input type="hidden" name="history" id="historyInput">
                    </div>
                    <div class="form-group">
                        <label class="field-label">Our Mission</label>
                        <div id="missionEditor" class="editor-container"><?php echo $content['about_us']['mission'] ?? ''; ?></div>
                        <input type="hidden" name="mission" id="missionInput">
                    </div>
                    <div class="form-group">
                        <label class="field-label">Our Vision</label>
                        <div id="visionEditor" class="editor-container"><?php echo $content['about_us']['vision'] ?? ''; ?></div>
                        <input type="hidden" name="vision" id="visionInput">
                    </div>
                </div>

                <div class="settings-section-title">
                    <ion-icon name="call"></ion-icon> Contact Information
                </div>
                <div class="settings-card">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="field-label">Physical Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($content['contact_us']['address'] ?? ''); ?>" required style="padding: 12px; border-radius: 8px;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label class="field-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($content['contact_us']['email'] ?? ''); ?>" required style="padding: 12px; border-radius: 8px;">
                        </div>
                        <div class="form-group">
                            <label class="field-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($content['contact_us']['phone'] ?? ''); ?>" required style="padding: 12px; border-radius: 8px;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="field-label">Office Hours</label>
                        <input type="text" name="hours" class="form-control" value="<?php echo htmlspecialchars($content['contact_us']['hours'] ?? ''); ?>" required style="padding: 12px; border-radius: 8px;">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin: 40px 0;">
                    <button type="submit" class="btn btn-primary" style="font-weight: 600;">
                        <ion-icon name="save-outline"></ion-icon> Save All Changes
                    </button>
                </div>
            </form>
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

        // Initialize Quill editors
        const toolbarOptions = [
            ['bold', 'italic', 'underline'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            ['clean']
        ];

        const historyEditor = new Quill('#historyEditor', { theme: 'snow', modules: { toolbar: toolbarOptions } });
        const missionEditor = new Quill('#missionEditor', { theme: 'snow', modules: { toolbar: toolbarOptions } });
        const visionEditor = new Quill('#visionEditor', { theme: 'snow', modules: { toolbar: toolbarOptions } });

        // Sync Quill content with hidden inputs on form submission
        const form = document.getElementById('contentForm');
        form.onsubmit = function() {
            document.getElementById('historyInput').value = historyEditor.root.innerHTML;
            document.getElementById('missionInput').value = missionEditor.root.innerHTML;
            document.getElementById('visionInput').value = visionEditor.root.innerHTML;
        };
    </script>
</body>
</html>
