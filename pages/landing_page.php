<?php
session_start();

$user = $_SESSION['logged_in_user'] ?? null;
$roleType = $_SESSION['role_type'] ?? 'guest';
$isVerified = $user['is_verified'] ?? false;

// Determine Profile Link based on role
$profileLink = ($roleType === 'admin') ? 'profile_admin.php' : 'profile_user.php';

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagbag E-Services</title>
    <link rel="stylesheet" href="index.css">
    <!-- Ionicons for Icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.9rem;
        }
        .dropdown-content a:hover { background-color: #f1f1f1; }
        .dropdown:hover .dropdown-content { display: block; }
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

                <a href="landing_page.php" class="nav-link active">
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

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <!-- Hamburger Menu -->
                <button class="menu-toggle" id="menuToggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </button>

                <!-- Right Side Info -->
                <div style="display: flex; align-items: center; gap: 20px;">
                    <?php if ($user): ?>
                    <div class="welcome-text" style="color: var(--text-muted); font-size: 0.9rem; display: block;">
                        <?php echo $welcomeMessage; ?>
                    </div>

                    <!-- Notification Bell -->
                    <div class="dropdown">
                        <button style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; position: relative;">
                            <ion-icon name="notifications-outline"></ion-icon>
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">2</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="notifications.php"><strong>System Update</strong><br><span style="font-size:0.8rem; color:gray;">System maintenance scheduled.</span></a>
                            <a href="notifications.php"><strong>Document Ready</strong><br><span style="font-size:0.8rem; color:gray;">Your clearance is ready.</span></a>
                            <a href="notifications.php" style="text-align: center; color: var(--primary-color);">View All</a>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <div style="width: 40px; height: 40px; background: #3b82f6; border-radius: 50%; color: white; display: flex; justify-content: center; align-items: center; font-weight: bold;">
                            <?php echo strtoupper(substr($user['first_name'] ?? 'U', 0, 1) . substr($user['last_name'] ?? 'B', 0, 1)); ?>
                        </div>
                        <div class="dropdown-content">
                            <a href="<?php echo $profileLink; ?>">Profile Settings</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                    <?php
else: ?>
                    <a href="login.php" class="btn btn-primary" style="width: auto; padding: 8px 20px; font-size: 0.9rem;">Login</a>
                    <?php
endif; ?>
                </div>
            </div>

            <div class="hero-section">
                <h1 class="hero-title">Welcome to Bagbag</h1>
                <p class="hero-subtitle">Your digital gateway to barangay services, announcements, and community updates. Bringing the barangay closer to you.</p>
            </div>

            <h2 style="color: var(--text-color); margin-bottom: 1.5rem;">Featured Updates</h2>
            
            <!-- Update Grid -->
            <div class="update-grid">
                <a href="view_post.php?id=cleanup" class="update-card" style="background-image: url('uploads/cleanup_featured.png');">
                    <h3>Barangay Clean-up Drive</h3>
                    <p>Click to view Full Details</p>
                </a>
                <a href="view_post.php?id=health" class="update-card lime-overlay" style="background-image: url('uploads/medical_featured.png');">
                    <h3>Health Mission 2024</h3>
                    <p>Click to view Full Details</p>
                </a>
                <a href="view_post.php?id=sports" class="update-card" style="background-image: url('uploads/sports_featured.jpg');">
                    <h3>Youth Sports League</h3>
                    <p>Click to view Full Details</p>
                </a>
            </div>

            <!-- Bottom Widgets -->
            <div class="widget-grid">
                <!-- Announcement Widget -->
                <div class="widget-card">
                    <div class="widget-title">
                        <ion-icon name="megaphone-outline"></ion-icon> Latest Announcement
                    </div>
                    <h4 style="margin: 0 0 5px 0;">Barangay Assembly 2024</h4>
                    <div class="date">October 15, 2024</div>
                    <p style="font-size: 0.9rem; line-height: 1.5; color: #4b5563;">
                        Join us for the semi-annual Barangay Assembly this coming Saturday at the Covered Court...
                    </p>
                    <a href="announcements.php?id=11" class="read-more-btn" style="display: inline-block; text-decoration: none;">Read Full Announcement</a>
                </div>

                <!-- Earnings Widget -->
                <div class="widget-card">
                    <div class="widget-title">
                        <ion-icon name="trending-up-outline"></ion-icon> MRF Latest Earnings
                    </div>
                    <div class="earnings-content">
                        <div class="earning-item">
                            <span>Total Recyclables Sold</span>
                            <span style="font-weight: 600;">₱ 15,450.00</span>
                        </div>
                        <div class="earning-item">
                            <span>Compost Sales</span>
                            <span style="font-weight: 600;">₱ 3,200.00</span>
                        </div>
                    </div>
                    
                    <div class="total-earnings">
                        <span>Total Earnings (This Month)</span>
                        <span>₱ 18,650.00</span>
                    </div>
                    <p class="note">Updated: Oct 12, 2024</p>
                </div>

                <!-- Photos Widget -->
                <div class="widget-card">
                    <div class="widget-title">
                        <ion-icon name="images-outline"></ion-icon> Latest Activity Photos
                    </div>
                    <div class="photo-grid">
                        <div class="photo-item">
                            <img src="uploads/community_garden.jpg" alt="Community Garden">
                            <div class="photo-caption">Community Garden</div>
                        </div>
                        <div class="photo-item">
                            <img src="uploads/feeding_program.jpg" alt="Feeding Program">
                            <div class="photo-caption">Feeding Program</div>
                        </div>
                        <div class="photo-item">
                            <img src="uploads/road_repair.jpg" alt="Road Repair">
                            <div class="photo-caption">Road Repair</div>
                        </div>
                        <div class="photo-item">
                            <img src="uploads/zumba_session.jpg" alt="Zumba Session">
                            <div class="photo-caption">Zumba Session</div>
                        </div>
                    </div>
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
