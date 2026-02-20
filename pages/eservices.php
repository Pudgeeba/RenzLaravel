<?php
session_start();

$user = $_SESSION['logged_in_user'] ?? null;
$roleType = $_SESSION['role_type'] ?? 'guest';
$isVerified = $user['is_verified'] ?? false;

// Prepare Welcome Message (same as landing page)
$welcomeMessage = "";
if ($user) {
    if ($roleType === 'admin') {
        $welcomeMessage = "Welcome <strong>" . htmlspecialchars($user['role'] ?? 'Admin') . ", " . htmlspecialchars($user['first_name'] ?? '') . "</strong>";
    }
    else {
        $welcomeMessage = "Welcome, <strong>" . htmlspecialchars($user['first_name'] ?? '') . "</strong>";
    }
}

$services = [
    ['icon' => 'document-text-outline', 'title' => 'Barangay Clearance', 'desc' => 'Apply for a clearance for employment, business, or other purposes.'],
    ['icon' => 'home-outline', 'title' => 'Certificate of Residency', 'desc' => 'Obtain a certificate proving your residency in Barangay Bagbag.'],
    ['icon' => 'wallet-outline', 'title' => 'Indigency Certificate', 'desc' => 'Request for Certificate of Indigency for medical or financial assistance.'],
    ['icon' => 'id-card-outline', 'title' => 'Barangay ID', 'desc' => 'Apply for a Barangay Identification Card.'],
    ['icon' => 'create-outline', 'title' => 'Record Update Request', 'desc' => 'Request updates to your resident record/profile.']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Services</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .service-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .service-title {
            color: var(--text-color);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }
        .service-desc {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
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
                <a href="eservices.php" class="nav-link active">
                    <ion-icon name="document-text-outline"></ion-icon> E-Services
                </a>
                <a href="announcements.php" class="nav-link">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>
                <a href="contact.php" class="nav-link">
                    <ion-icon name="call-outline"></ion-icon> Contact Us
                </a>
                <a href="about.php" class="nav-link">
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
                    <div style="font-weight: 500; color: var(--text-muted);">E-Services</div>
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

            <h1 class="hero-title">E-Services</h1>
            <p class="hero-subtitle">Conveniently access barangay services online.</p>

            <div class="service-grid">
                <?php foreach ($services as $s): ?>
                    <!-- Create URL friendly slug from title -->
                    <?php $slug = str_replace(' ', '_', $s['title']); ?>
                    <div class="service-card" style="text-decoration: none; color: inherit; display: block; <?php echo !$isVerified ? 'cursor: not-allowed; opacity: 0.8;' : ''; ?>" 
                        <?php if ($isVerified): ?>onclick="window.location.href='service_form.php?service=<?php echo $slug; ?>'"<?php
    endif; ?>>
                        <div class="service-icon"><ion-icon name="<?php echo $s['icon']; ?>"></ion-icon></div>
                        <h3 class="service-title"><?php echo $s['title']; ?></h3>
                        <p class="service-desc"><?php echo $s['desc']; ?></p>
                        <?php if ($isVerified): ?>
                            <div class="btn btn-primary" style="margin-top: 15px; width: auto; display: inline-block;">Apply Now</div>
                        <?php
    else: ?>
                            <div class="btn btn-secondary" style="margin-top: 15px; width: auto; display: inline-block; background-color: #e5e7eb; color: #6b7280; border: none;" title="Verification Required">
                                <?php echo $user ? 'Verification Required' : 'Login to Apply'; ?>
                            </div>
                        <?php
    endif; ?>
                    </div>
                <?php
endforeach; ?>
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
