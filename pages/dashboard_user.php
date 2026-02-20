<?php
session_start();

if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['logged_in_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - AntiGravity Simulation</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container dashboard">
        <!-- Sidebar/Profile Section -->
        <aside class="sidebar">
                <!-- Profile Section with Tags -->
                 <div style="text-align: center; margin-bottom: 30px;">
                    <div style="width: 100px; height: 100px; background: #e0e7ff; color: #4338ca; border-radius: 50%; margin: 0 auto 15px; display: flex; justify-content: center; align-items: center; font-size: 2.5rem; font-weight: bold;">
                        <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                    </div>
                    <h3 style="margin: 0; color: var(--text-color);"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                    <p style="margin: 5px 0; color: var(--text-muted);"><?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <!-- Simulated Data for Display (if not in DB yet) -->
                    <?php
                        // Simulate extra fields if they don't exist in the session user yet
                        $dob = isset($user['birthday']) ? $user['birthday'] : '1960-05-15'; // Use existing birthday or default
                        $civil_status = isset($user['civil_status']) ? $user['civil_status'] : 'Solo Parent';
                        $is_pwd = isset($user['is_pwd']) ? $user['is_pwd'] : 'Yes';

                        // Calculate Age
                        $birthDate = new DateTime($dob);
                        $today = new DateTime('today');
                        $age = $birthDate->diff($today)->y;
                    ?>
                    
                    <div style="margin-top: 10px; font-size: 0.9rem; color: var(--text-color);">
                        <strong>Age:</strong> <?php echo $age; ?> years old
                    </div>

                    <!-- Tags -->
                    <div style="display: flex; gap: 5px; justify-content: center; flex-wrap: wrap; margin-top: 15px;">
                        <?php if($age >= 60): ?>
                        <span style="background: #fef3c7; color: #d97706; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; border: 1px solid #fcd34d;">Senior Citizen</span>
                        <?php endif; ?>

                        <?php if($is_pwd === 'Yes'): ?>
                        <span style="background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; border: 1px solid #bae6fd;">PWD</span>
                        <?php endif; ?>

                        <?php if($civil_status === 'Solo Parent'): ?>
                        <span style="background: #fce7f3; color: #db2777; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; border: 1px solid #fbcfe8;">Solo Parent</span>
                        <?php endif; ?>
                    </div>
                 </div>

                <nav style="flex: 1;">
                    <a href="#" class="nav-link active">
                        <ion-icon name="grid-outline"></ion-icon> Dashboard
                    </a>
                    <a href="profile.php" class="nav-link">
                        <ion-icon name="person-outline"></ion-icon> My Profile
                    </a>
                    <a href="services.php" class="nav-link">
                        <ion-icon name="documents-outline"></ion-icon> E-Services
                    </a>
                    <a href="announcements.php" class="nav-link">
                        <ion-icon name="megaphone-outline"></ion-icon> Announcements
                    </a>
                </nav>
                <a href="logout.php" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: auto;">Logout</a>
        </aside>

        <main class="main-content">
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title">Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h1>
                    <p style="color: var(--text-muted); margin-top: 0.5rem;">User Dashboard</p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                    <p><strong>Birthday:</strong> <?php echo htmlspecialchars($user['birthday']); ?></p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
