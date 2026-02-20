<?php
session_start();

$user = $_SESSION['logged_in_user'] ?? null;
$roleType = $_SESSION['role_type'] ?? 'guest';

// Prepare Welcome Message
$welcomeMessage = "";
if ($user) {
    if ($roleType === 'admin') {
        $welcomeMessage = "Welcome <strong>" . htmlspecialchars($user['role'] ?? 'Admin') . ", " . htmlspecialchars($user['first_name'] ?? '') . "</strong>";
    }
    else {
        $welcomeMessage = "Welcome, <strong>" . htmlspecialchars($user['first_name'] ?? '') . "</strong>";
    }
}

$content = [
    'history' => 'Loading history...',
    'mission' => 'Loading mission...',
    'vision' => 'Loading vision...'
];
$jsonFile = __DIR__ . '/../data/content.json';
if (file_exists($jsonFile)) {
    $data = json_decode(file_get_contents($jsonFile), true);
    if (isset($data['about_us'])) {
        $content = $data['about_us'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .section { margin-bottom: 40px; }
        .section h2 { color: var(--primary-color); border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 20px; }
        .photos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; }
        .photo-item { height: 150px; background: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6b7280; font-size: 0.9rem; }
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
                <a href="#" class="nav-link">
                    <ion-icon name="people-outline"></ion-icon> MRF
                </a>
                <a href="eservices.php" class="nav-link">
                    <ion-icon name="document-text-outline"></ion-icon> E-Services
                </a>
                <a href="announcements.php" class="nav-link">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>
                <a href="contact.php" class="nav-link">
                    <ion-icon name="call-outline"></ion-icon> Contact Us
                </a>
                <a href="about.php" class="nav-link active">
                    <ion-icon name="information-circle-outline"></ion-icon> About Us
                </a>

                <?php if ($user && $roleType !== 'admin'): ?>
                <a href="profile_user.php" class="nav-link">
                    <ion-icon name="person-outline"></ion-icon> My Profile
                </a>
                <?php
endif; ?>
            </nav>

            <?php if ($user): ?>
            <a href="logout.php" class="nav-link" style="margin-top: auto; color: rgba(255,255,255,0.7);">
                <ion-icon name="log-out-outline"></ion-icon> Logout
            </a>
            <?php
else: ?>
            <div style="margin-top: auto; padding: 10px;">
                <a href="login.php" class="btn btn-primary" style="width: 100%; margin-bottom: 10px; display: block; text-align: center;">Login</a>
                <a href="register_user.php" class="btn btn-secondary" style="width: 100%; display: block; text-align: center;">Register</a>
            </div>
            <?php
endif; ?>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="overlay"></div>

        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="menu-toggle" id="menuToggle">
                        <ion-icon name="menu-outline"></ion-icon>
                    </button>
                    <div style="font-weight: 500; color: var(--text-muted);">About Us</div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <?php if ($user): ?>
                    <div class="welcome-text" style="color: var(--text-muted); font-size: 0.9rem; display: block;">
                        <?php echo $welcomeMessage; ?>
                    </div>
                    <?php
endif; ?>
                </div>
            </div>
            <h1 class="hero-title">About Brgy. Bagbag</h1>
            
            <div class="section">
                <h2>Our History</h2>
                <div style="line-height: 1.6; color: var(--text-color);">
                    <?php echo $content['history']; ?>
                </div>
            </div>

            <div class="section">
                <h2>Our Mission</h2>
                <div style="line-height: 1.6; color: var(--text-color);">
                    <?php echo $content['mission']; ?>
                </div>
            </div>

            <div class="section">
                <h2>Our Vision</h2>
                <div style="line-height: 1.6; color: var(--text-color);">
                    <?php echo $content['vision']; ?>
                </div>
            </div>

            <div class="section">
                <h2>Barangay Officials</h2>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--border-color);"><strong>Punong Barangay:</strong> Hon. Richard V. Ambita</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--border-color);"><strong>Kagawad:</strong> Hon. Juan Dela Cruz</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--border-color);"><strong>Kagawad:</strong> Hon. Maria Clara</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--border-color);"><strong>Kagawad:</strong> Hon. Crisostomo Ibarra</li>
                    <li style="padding: 10px 0; border-bottom: 1px solid var(--border-color);"><strong>SK Chairperson:</strong> Hon. Basilio Sisa</li>
                </ul>
            </div>

            <div class="section">
                <h2>Facilities</h2>
                <ul style="line-height: 1.6;">
                    <li>Multi-Purpose Covered Court</li>
                    <li>Barangay Health Center</li>
                    <li>Daycare Center</li>
                    <li>Materials Recovery Facility (MRF)</li>
                    <li>Community Garden</li>
                </ul>
            </div>

            <div class="section">
                <h2>Activity Photos</h2>
                <div class="photos-grid">
                    <div class="photo-item">General Assembly</div>
                    <div class="photo-item">Medical Mission</div>
                    <div class="photo-item">Feeding Program</div>
                    <div class="photo-item">Sports Fest</div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('overlay');

        function toggleMenu() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        menuToggle.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);
    </script>
</body>
</html>
