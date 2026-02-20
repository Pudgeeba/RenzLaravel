<?php
session_start();
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

// Simulated Notifications
$notifications = [
    ['icon' => 'checkmark-circle', 'color' => 'green', 'title' => 'Password Updated', 'time' => '2 mins ago', 'msg' => 'Your account password has been successfully changed.'],
    ['icon' => 'document-text', 'color' => 'blue', 'title' => 'Clearance Ready', 'time' => '1 hour ago', 'msg' => 'Your Barangay Clearance request #BC-2024-889 is ready for pickup.'],
    ['icon' => 'information-circle', 'color' => 'orange', 'title' => 'Profile Info Updated', 'time' => 'Yesterday', 'msg' => 'Your contact details have been updated successfully.'],
    ['icon' => 'alert-circle', 'color' => 'red', 'title' => 'Payment Failed', 'time' => '2 days ago', 'msg' => 'Transaction #TRX-998 failed. Please try again.'],
    ['icon' => 'happy', 'color' => 'teal', 'title' => 'Indigency Approved', 'time' => '3 days ago', 'msg' => 'Your Certificate of Indigency has been approved and emailed to you.']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .notif-list { display: flex; flex-direction: column; gap: 15px; max-width: 800px; }
        .notif-item {
            background: white;
            border: 1px solid var(--border-color);
            padding: 15px;
            border-radius: 8px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        .notif-icon {
            font-size: 1.5rem;
            margin-top: 2px;
        }
        .notif-content h4 { margin: 0 0 5px 0; font-size: 1rem; color: var(--text-color); }
        .notif-content p { margin: 0; font-size: 0.9rem; color: var(--text-muted); }
        .notif-time { font-size: 0.8rem; color: #9ca3af; margin-top: 5px; display: block; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">Project BIG-ES</div>
            <nav style="flex: 1;">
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
                <a href="about.php" class="nav-link">
                    <ion-icon name="information-circle-outline"></ion-icon> About Us
                </a>
            </nav>

            <a href="logout.php" class="nav-link" style="margin-top: auto; color: rgba(255,255,255,0.7);">
                <ion-icon name="log-out-outline"></ion-icon> Logout
            </a>
        </div>

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="overlay"></div>

        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <button class="menu-toggle" id="menuToggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </button>
                <div style="font-weight: 500; color: var(--text-muted);">Notifications</div>
            </div>
            <h1 class="hero-title">Notifications</h1>
            
            <div class="notif-list">
                <?php foreach ($notifications as $n): ?>
                    <div class="notif-item">
                        <div class="notif-icon" style="color: <?php echo $n['color']; ?>">
                            <ion-icon name="<?php echo $n['icon']; ?>"></ion-icon>
                        </div>
                        <div class="notif-content">
                            <h4><?php echo $n['title']; ?></h4>
                            <p><?php echo $n['msg']; ?></p>
                            <span class="notif-time"><?php echo $n['time']; ?></span>
                        </div>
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
