<?php
session_start();
if (!isset($_SESSION['logged_in_user'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 'default';

// Simulated Database of Posts
$posts = [
    'cleanup' => [
        'title' => 'Barangay Clean-up Drive',
        'date' => 'October 20, 2024',
        'content' => 'Join us for a community-wide clean-up drive! We will be targeting the creek areas and main roads. Volunteers will be provided with cleaning materials and snacks. Let\'s work together for a cleaner Bagbag!',
        'image' => 'uploads/cleanup_featured.png'
    ],
    'health' => [
        'title' => 'Health Mission 2024',
        'date' => 'October 25, 2024',
        'content' => 'Free medical and dental check-ups for all residents. Services include blood pressure monitoring, vitamin distribution, and tooth extraction. Venue: Barangay Covered Court.',
        'image' => 'uploads/medical_featured.png'
    ],
    'sports' => [
        'title' => 'Youth Sports League',
        'date' => 'November 1, 2024',
        'content' => 'Calling all aspiring athletes! Registration for the annual Basketball and Volleyball league is now open. Categories: Juniors (12-17) and Seniors (18-25). Register at the Barangay Hall.',
        'image' => 'uploads/sports_featured.jpg'
    ],
    'ayuda' => [
        'title' => 'Ayuda Program Distribution',
        'date' => 'October 15, 2024',
        'content' => 'Financial assistance distribution for qualified beneficiaries will start at 8:00 AM. Please bring your valid ID andstub number. Priority will be given to Senior Citizens and PWDs.',
        'image' => 'https://via.placeholder.com/800x400/00897b/ffffff?text=Ayuda+Program'
    ]
];

$post = $posts[$id] ?? [
    'title' => 'Post Not Found',
    'date' => '',
    'content' => 'The content you are looking for does not exist.',
    'image' => ''
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['title']; ?> - Bagbag E-Services</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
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

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <button class="menu-toggle" id="menuToggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </button>
                <div style="font-weight: 500; color: var(--text-muted);">Post Details</div>
            </div>

            <div class="card">
                <?php if ($post['image']): ?>
                    <img src="<?php echo $post['image']; ?>" alt="Post Image" style="width: 100%; height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">
                <?php
endif; ?>
                
                <h1 style="color: var(--primary-color); margin-bottom: 5px;"><?php echo $post['title']; ?></h1>
                <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.9rem;"><?php echo $post['date']; ?></p>
                
                <div style="line-height: 1.6; color: var(--text-color);">
                    <?php echo nl2br($post['content']); ?>
                </div>

                <div style="margin-top: 30px;">
                    <a href="landing_page.php" class="btn btn-secondary" style="width: auto; display: inline-flex;">Go Back</a>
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
