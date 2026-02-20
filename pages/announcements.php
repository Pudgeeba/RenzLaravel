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

$announcements = [];
$jsonFile = __DIR__ . '/../data/announcements.json';
if (file_exists($jsonFile)) {
    $jsonData = file_get_contents($jsonFile);
    $announcements = json_decode($jsonData, true) ?? [];
}

// Fallback if empty or error
if (empty($announcements)) {
    $announcements = [
        [
            'id' => 1,
            'title' => 'No Announcements',
            'date' => date('M d, Y'),
            'category' => 'System',
            'summary' => 'There are no active announcements at this time.',
            'details' => 'Please check back later for updates.'
        ]
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Announcements</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        .announcement-item {
            background: white;
            border: 1px solid var(--border-color);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }
        .announcement-item:hover {
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .announcement-meta {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .announcement-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0 0 10px 0;
        }
        .announcement-details {
            display: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed var(--border-color);
            color: var(--text-color);
        }
        .announcement-item.active .announcement-details {
            display: block;
        }
        .announcement-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
            background-color: #f3f4f6;
        }
        .announcement-content-header {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }
        .announcement-thumb {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }
        @media (max-width: 600px) {
            .announcement-content-header {
                flex-direction: column;
            }
            .announcement-thumb {
                width: 100%;
                height: 180px;
            }
        }
        /* Highlight effect for deep-linked item */
        .announcement-item.highlighted {
            border: 2px solid var(--primary-color);
            background-color: #f0fdf9; 
        }
    </style>
</head>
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
                <a href="announcements.php" class="nav-link active">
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
                <div style="display: flex; align-items: center; gap: 15px;">
                    <button class="menu-toggle" id="menuToggle">
                        <ion-icon name="menu-outline"></ion-icon>
                    </button>
                    <div style="font-weight: 500; color: var(--text-muted);">Bagbag Announcements</div>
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

            <h1 class="hero-title">General Announcements</h1>
            <p class="hero-subtitle" style="margin-bottom: 30px;">Latest updates, events, and advisories in Barangay Bagbag.</p>

            <div class="announcement-list">
                <?php foreach ($announcements as $a): ?>
                    <div class="announcement-item" id="announcement-<?php echo $a['id']; ?>" onclick="toggleDetails(this)">
                        <div class="announcement-content-header">
                            <?php if (!empty($a['image'])): ?>
                                <img src="<?php echo htmlspecialchars($a['image']); ?>" class="announcement-thumb">
                            <?php
    endif; ?>
                            <div style="flex: 1;">
                                <div class="announcement-meta">
                                    <?php echo $a['date']; ?> • <span style="color: var(--primary-color); font-weight: 600;"><?php echo $a['category']; ?></span>
                                </div>
                                <h3 class="announcement-title"><?php echo $a['title']; ?></h3>
                                <p style="margin: 0; color: #4b5563;"><?php echo $a['summary']; ?></p>
                            </div>
                        </div>
                        
                        <div class="announcement-details">
                            <?php if (!empty($a['image'])): ?>
                                <img src="<?php echo htmlspecialchars($a['image']); ?>" class="announcement-image">
                            <?php
    endif; ?>
                            <p><?php echo $a['details']; ?></p>
                        </div>
                    </div>
                <?php
endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar'); // Assuming a .sidebar element exists elsewhere
        const overlay = document.getElementById('overlay');

        function toggleMenu() {
            if (sidebar) { // Check if sidebar exists before toggling
                sidebar.classList.toggle('open');
            }
            overlay.classList.toggle('active');
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', toggleMenu);
        }
        if (overlay) {
            overlay.addEventListener('click', toggleMenu);
        }

        function toggleDetails(element) {
            // Remove highlight from others if any
            document.querySelectorAll('.announcement-item').forEach(el => el.classList.remove('highlighted'));
            element.classList.toggle('active');
        }

        // Check for ID parameter in URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const id = urlParams.get('id');
            
            if (id) {
                const targetElement = document.getElementById('announcement-' + id);
                if (targetElement) {
                    toggleDetails(targetElement); // Open it
                    targetElement.classList.add('highlighted'); // Highlight it
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
</body>
</html>
