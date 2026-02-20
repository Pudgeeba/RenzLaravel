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
    'address' => 'Loading...',
    'email' => 'Loading...',
    'phone' => 'Loading...',
    'hours' => 'Loading...'
];
$jsonFile = __DIR__ . '/../data/content.json';
if (file_exists($jsonFile)) {
    $data = json_decode(file_get_contents($jsonFile), true);
    if (isset($data['contact_us'])) {
        $content = $data['contact_us'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .contact-grid {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .contact-info { flex: 1; min-width: 300px; }
        .contact-map { flex: 2; min-width: 300px; height: 400px; background: #e5e7eb; border-radius: 12px; overflow: hidden; }
        .info-card {
            background: white; border: 1px solid var(--border-color); padding: 20px; border-radius: 8px; margin-bottom: 20px;
        }
        .info-item { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .info-item ion-icon { font-size: 1.5rem; color: var(--primary-color); }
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
                <a href="contact.php" class="nav-link active">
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
                    <div style="font-weight: 500; color: var(--text-muted);">Contact Us</div>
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
            <h1 class="hero-title">Contact Us</h1>
            <p class="hero-subtitle">Get in touch with Barangay Bagbag.</p>

            <div class="contact-grid">
                <div class="contact-info">
                    <div class="info-card">
                        <h3>Contact Information</h3>
                        <div class="info-item">
                            <ion-icon name="location"></ion-icon>
                            <div>
                                <strong>Address</strong>
                                <p style="margin: 0; color: var(--text-muted);"><?php echo $content['address']; ?></p>
                            </div>
                        </div>
                        <div class="info-item">
                            <ion-icon name="mail"></ion-icon>
                            <div>
                                <strong>Email</strong>
                                <p style="margin: 0; color: var(--text-muted);"><?php echo $content['email']; ?></p>
                            </div>
                        </div>
                        <div class="info-item">
                            <ion-icon name="call"></ion-icon>
                            <div>
                                <strong>Phone</strong>
                                <p style="margin: 0; color: var(--text-muted);"><?php echo $content['phone']; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3>Office Hours</h3>
                        <p><?php echo $content['hours']; ?></p>
                        <p>Saturday: 8:00 AM - 12:00 NN</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>

                <div class="contact-map">
                    <!-- Embedded Google Map -->
                    <iframe 
                        width="100%" 
                        height="100%" 
                        style="border:0" 
                        loading="lazy" 
                        allowfullscreen
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15435.53860506306!2d121.03437149999999!3d14.7196013!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b05555555555%3A0x5555555555555555!2sBarangay%20Bagbag%2C%20Quezon%20City!5e0!3m2!1sen!2sph!4v1600000000000!5m2!1sen!2sph">
                    </iframe>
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
