<?php
session_start();
if (!isset($_SESSION['logged_in_user']) || $_SESSION['role_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin = $_SESSION['logged_in_user'];

// Handle Form Submission
$jsonFile = __DIR__ . '/../data/announcements.json';
$uploadBaseDir = __DIR__ . '/uploads/announcements/';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentData = [];
    if (file_exists($jsonFile)) {
        $currentData = json_decode(file_get_contents($jsonFile), true) ?? [];
    }

    if (isset($_POST['delete_id'])) {
        // DELETE
        $idToDelete = $_POST['delete_id'];
        $currentData = array_filter($currentData, function ($a) use ($idToDelete) {
            return $a['id'] != $idToDelete;
        });
        $currentData = array_values($currentData); // Re-index
    }
    elseif (isset($_POST['edit_id'])) {
        // UPDATE
        $editId = $_POST['edit_id'];
        foreach ($currentData as &$a) {
            if ($a['id'] == $editId) {
                $a['title'] = $_POST['title'];
                $a['date'] = $_POST['date'];
                $a['category'] = $_POST['category'];
                $a['summary'] = $_POST['summary'];
                $a['target_audience'] = $_POST['target_audience'] ?? 'All';

                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    if (!is_dir($uploadBaseDir)) {
                        mkdir($uploadBaseDir, 0777, true);
                    }
                    $fileName = time() . '_' . basename($_FILES['image']['name']);
                    $targetPath = $uploadBaseDir . $fileName;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                        $a['image'] = 'uploads/announcements/' . $fileName;
                    }
                }
                break;
            }
        }
    }
    elseif (isset($_POST['title'])) {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir($uploadBaseDir)) {
                mkdir($uploadBaseDir, 0777, true);
            }
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadBaseDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/announcements/' . $fileName; // Relative path for storage
            }
        }

        // CREATE
        $newAnnouncement = [
            'id' => uniqid(),
            'title' => $_POST['title'],
            'date' => $_POST['date'],
            'category' => $_POST['category'],
            'status' => 'Published',
            'summary' => $_POST['summary'],
            'details' => $_POST['details'],
            'target_audience' => $_POST['target_audience'] ?? 'All',
            'image' => $imagePath,
            'created_at' => date('Y-m-d H:i:s')
        ];
        array_unshift($currentData, $newAnnouncement); // Add to top
    }

    file_put_contents($jsonFile, json_encode($currentData, JSON_PRETTY_PRINT));
    header("Location: admin_public_announcements.php"); // Redirect to avoid resubmission
    exit();
}

// Read Data
$announcements = [];
if (file_exists($jsonFile)) {
    $announcements = json_decode(file_get_contents($jsonFile), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Announcements - Admin Panel</title>
    <link rel="stylesheet" href="index.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
         .dropdown { position: relative; display: inline-block; }
         .dropdown-content { display: none; position: absolute; right: 0; background-color: white; min-width: 160px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); z-index: 1; border-radius: 8px; }
         .dropdown-content a { color: black; padding: 12px 16px; text-decoration: none; display: block; font-size: 0.9rem; }
         .dropdown-content a:hover { background-color: #f1f1f1; }
         .dropdown:hover .dropdown-content { display: block; }
         
         .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
          .modal-content { background-color: #fefefe; margin: 5% auto; padding: 25px; border: 1px solid #888; width: 60%; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
          .form-label { color: var(--primary-color); font-weight: 600; margin-bottom: 8px; display: block; font-size: 0.9rem; }

          /* Quill Styles */
         .ql-container { height: 150px; border-radius: 0 0 8px 8px; }
         .ql-toolbar { border-radius: 8px 8px 0 0; background: #f9fafb; }
    </style>
    <!-- Quill Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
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

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'Barangay Admin'): ?>
                <a href="resident_verification.php" class="nav-link">
                    <ion-icon name="people-outline"></ion-icon> Resident Verification
                </a>
                <a href="service_approvals.php" class="nav-link">
                    <ion-icon name="documents-outline"></ion-icon> E-Services
                </a>
                <?php
endif; ?>

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'MRF Admin'): ?>
                <a href="admin_mrf.php" class="nav-link">
                    <ion-icon name="trash-outline"></ion-icon> MRF Management
                </a>
                <?php
endif; ?>

                <a href="admin_public_announcements.php" class="nav-link active">
                    <ion-icon name="megaphone-outline"></ion-icon> Announcements
                </a>

                <?php if ($admin['role'] === 'System Admin' || $admin['role'] === 'Barangay Admin'): ?>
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
                        <span style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-right: 10px;">Welcome <strong><?php echo htmlspecialchars($admin['role'] ?? 'Admin'); ?>, <?php echo htmlspecialchars($admin['first_name'] ?? ''); ?></strong></span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="dropdown">
                        <button style="background: none; border: none; font-size: 1.5rem; color: var(--text-muted); cursor: pointer; position: relative;">
                            <ion-icon name="notifications-outline"></ion-icon>
                            <span style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 5px; border-radius: 50%;">2</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="#"><strong>New Resident</strong><br><span style="font-size:0.8rem; color:gray;">Juan Dela Cruz submitted requirements.</span></a>
                            <a href="#"><strong>System Update</strong><br><span style="font-size:0.8rem; color:gray;">Patch v2.2 deployed.</span></a>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <div style="width: 40px; height: 40px; background: #84cc16; border-radius: 50%; color: white; display: flex; justify-content: center; align-items: center; font-weight: bold;">
                            <?php echo strtoupper(substr($admin['first_name'] ?? 'A', 0, 1) . substr($admin['last_name'] ?? 'D', 0, 1)); ?>
                        </div>
                        <div class="dropdown-content">
                            <a href="profile_admin.php">Profile Settings</a>
                            <a href="logout.php">Sign Out</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 20px;">
                <p style="margin: 0; color: var(--text-muted);">Manage advisories visible to residents</p>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-bottom: 25px;">
                <button class="btn btn-primary" onclick="openModal()">
                    <ion-icon name="add-circle"></ion-icon> 
                    Create New Announcement
                </button>
            </div>

            <div class="card">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 2px solid #f3f4f6;">
                            <th style="padding: 15px; width: 80px;">Image</th>
                            <th style="padding: 15px;">Title</th>
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px;">Category</th>
                            <th style="padding: 15px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($announcements as $a): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 15px;">
                                <?php if (!empty($a['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($a['image']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                <?php
    else: ?>
                                    <div style="width: 60px; height: 60px; background: #f3f4f6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                        <ion-icon name="image-outline"></ion-icon>
                                    </div>
                                <?php
    endif; ?>
                            </td>
                            <td style="padding: 15px; font-weight: 500;">
                                <?php echo htmlspecialchars($a['title']); ?>
                                <?php if (isset($a['target_audience']) && $a['target_audience'] !== 'All'): ?>
                                    <span style="background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; margin-left: 10px;">
                                        For: <?php echo htmlspecialchars($a['target_audience']); ?>
                                    </span>
                                <?php
    endif; ?>
                            </td>
                            <td style="padding: 15px; color: var(--text-muted);"><?php echo htmlspecialchars($a['date']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($a['category']); ?></td>
                             <td style="padding: 15px;">
                                 <div style="display: flex; gap: 8px; align-items: center;">
                                    <button class="btn btn-secondary" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px;" onclick='viewAnnouncement(<?php echo htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8"); ?>)'>
                                        <ion-icon name="eye-outline"></ion-icon> View
                                    </button>
                                    <button class="btn" style="font-size: 0.75rem; min-height: 36px; padding: 0 12px; background: #84cc16; color: white; border: none;" onclick='openEditModal(<?php echo htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8"); ?>)'>
                                        <ion-icon name="create-outline"></ion-icon> Edit
                                    </button>
                                    <form method="POST" onsubmit="return confirm('Are you sure?');" style="display:flex; margin: 0;">
                                        <input type="hidden" name="delete_id" value="<?php echo $a['id']; ?>">
                                        <button type="submit" class="btn" style="border: 1px solid #ef4444; color: #ef4444; font-size: 0.75rem; min-height: 36px; padding: 0 12px; background: none;">
                                            <ion-icon name="trash-outline"></ion-icon> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php
endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal">
        <div class="modal-content" style="max-width: 700px; margin: 3% auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f3f4f6; padding-bottom: 15px;">
                <h2 style="margin: 0; color: var(--primary-color);">Create Announcement</h2>
                <span onclick="closeModal()" style="cursor:pointer; font-size: 1.5rem; color: #9ca3af;">&times;</span>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option>Utility</option>
                        <option>Advisory</option>
                        <option>Health</option>
                        <option>Event</option>
                        <option>Governance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Summary</label>
                    <div id="summaryEditor" style="background: white;"></div>
                    <input type="hidden" name="summary" id="summaryInput">
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" style="width: auto;" required>
                </div>
                <input type="hidden" name="details" value=""> <!-- Maintain structure -->
                
                <div class="form-group">
                    <label class="form-label">Target Audience</label>
                    <select name="target_audience" class="form-control">
                        <option value="All">Everyone</option>
                        <option value="Senior Citizen">Senior Citizens</option>
                        <option value="PWD">PWDs</option>
                        <option value="Solo Parent">Solo Parents</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label class="form-label">Attachment Image (Optional)</label>
                    <div style="border: 2px dashed var(--border-color); padding: 20px; border-radius: 12px; text-align: center;">
                        <input type="file" name="image" id="imageUpload" accept="image/*" style="display: none;">
                        <label for="imageUpload" style="cursor: pointer; color: var(--primary-color);">
                            <div id="imagePreviewContainer" style="display: none; margin-bottom: 15px;">
                                <img id="uploadPreview" src="" style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #e5e7eb;">
                            </div>
                            <ion-icon name="cloud-upload-outline" id="uploadIcon" style="font-size: 2rem; display: block; margin: 0 auto 10px;"></ion-icon>
                            <span id="fileName">Click to upload or drag and drop</span>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;">PNG, JPG up to 5MB</p>
                        </label>
                    </div>
                </div>

                <button type="submit" name="add_announcement" class="btn btn-primary">Post Announcement</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content" style="max-width: 700px; margin: 3% auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f3f4f6; padding-bottom: 15px;">
                <h2 style="margin: 0; color: var(--primary-color);">Edit Announcement</h2>
                <span onclick="closeEditModal()" style="cursor:pointer; font-size: 1.5rem; color: #9ca3af;">&times;</span>
            </div>
            <form method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="edit_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" id="edit_category" class="form-control">
                        <option>Utility</option>
                        <option>Advisory</option>
                        <option>Health</option>
                        <option>Event</option>
                        <option>Governance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Summary</label>
                    <div id="editSummaryEditor" style="background: white;"></div>
                    <input type="hidden" name="summary" id="editSummaryInput">
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" id="edit_date" class="form-control" style="width: auto;" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Target Audience</label>
                    <select name="target_audience" id="edit_target_audience" class="form-control">
                        <option value="All">Everyone</option>
                        <option value="Senior Citizen">Senior Citizens</option>
                        <option value="PWD">PWDs</option>
                        <option value="Solo Parent">Solo Parents</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label class="form-label">Replace Image (Optional)</label>
                    <div style="border: 2px dashed var(--border-color); padding: 20px; border-radius: 12px; text-align: center;">
                        <input type="file" name="image" id="editImageUpload" accept="image/*" style="display: none;">
                        <label for="editImageUpload" style="cursor: pointer; color: var(--primary-color);">
                            <div id="editImagePreviewContainer" style="margin-bottom: 15px;">
                                <img id="editUploadPreview" src="" style="max-width: 100%; max-height: 200px; border-radius: 8px; border: 1px solid #e5e7eb;">
                            </div>
                            <ion-icon name="cloud-upload-outline" id="editUploadIcon" style="font-size: 2rem; display: block; margin: 0 auto 10px;"></ion-icon>
                            <span id="editFileName">Click to change image</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Announcement</button>
            </form>
        </div>
    </div>

    <!-- View Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content" style="max-width: 700px; margin: 3% auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #f3f4f6; padding-bottom: 15px;">
                <h2 id="viewTitle" style="margin: 0; color: var(--primary-color);">Announcement Details</h2>
                <span onclick="closeViewModal()" style="cursor:pointer; font-size: 1.5rem; color: #9ca3af;">&times;</span>
            </div>
            
            <div id="viewImageContainer" style="margin-bottom: 20px; display: none;">
                <img id="viewImage" src="" style="width: 100%; max-height: 350px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                <div style="background: #f0fdf9; color: var(--primary-color); padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;" id="viewCategory"></div>
                <div style="color: var(--text-muted); font-size: 0.85rem; display: flex; align-items: center; gap: 5px;">
                    <ion-icon name="calendar-outline"></ion-icon> <span id="viewDate"></span>
                </div>
                <div style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;" id="viewAudience"></div>
            </div>

            <div id="viewSummary" style="color: #4b5563; line-height: 1.6; font-size: 1.05rem; padding: 15px; background: #f9fafb; border-radius: 8px;"></div>
            
            <div style="margin-top: 25px; display: flex; justify-content: flex-end;">
                <button class="btn btn-secondary" onclick="closeViewModal()" style="padding: 10px 25px;">Close</button>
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
        
        function openModal() { document.getElementById('createModal').style.display = 'block'; }
        function closeModal() { document.getElementById('createModal').style.display = 'none'; }
        
        function openViewModal() { document.getElementById('viewModal').style.display = 'block'; }
        function closeViewModal() { document.getElementById('viewModal').style.display = 'none'; }
        
        function openEditModal(a) {
            document.getElementById('edit_id').value = a.id;
            document.getElementById('edit_title').value = a.title;
            document.getElementById('edit_date').value = a.date;
            document.getElementById('edit_category').value = a.category;
            document.getElementById('edit_target_audience').value = a.target_audience || 'All';
            
            // Populate Quill
            editSummaryEditor.root.innerHTML = a.summary;
            
            // Image Preview
            const imgContainer = document.getElementById('editImagePreviewContainer');
            const img = document.getElementById('editUploadPreview');
            const icon = document.getElementById('editUploadIcon');
            if (a.image) {
                img.src = a.image;
                imgContainer.style.display = 'block';
                icon.style.display = 'none';
            } else {
                imgContainer.style.display = 'none';
                icon.style.display = 'block';
            }
            
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() { document.getElementById('editModal').style.display = 'none'; }

        function viewAnnouncement(a) {
            document.getElementById('viewTitle').textContent = a.title;
            document.getElementById('viewCategory').textContent = a.category;
            document.getElementById('viewDate').textContent = a.date;
            document.getElementById('viewAudience').textContent = 'For: ' + (a.target_audience || 'Everyone');
            document.getElementById('viewSummary').innerHTML = a.summary;

            const imgContainer = document.getElementById('viewImageContainer');
            const img = document.getElementById('viewImage');
            if (a.image) {
                img.src = a.image;
                imgContainer.style.display = 'block';
            } else {
                imgContainer.style.display = 'none';
            }
            openViewModal();
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('createModal')) {
                closeModal();
            }
            if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            }
            if (event.target == document.getElementById('viewModal')) {
                closeViewModal();
            }
        }
        // Create File listener for real-time name update and PREVIEW
        const imageUpload = document.getElementById('imageUpload');
        const fileNameLabel = document.getElementById('fileName');
        const uploadPreview = document.getElementById('uploadPreview');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const uploadIcon = document.getElementById('uploadIcon');

        if (imageUpload) {
            imageUpload.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    const file = e.target.files[0];
                    fileNameLabel.textContent = file.name;
                    
                    // Live Preview Logic
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        uploadPreview.src = event.target.result;
                        imagePreviewContainer.style.display = 'block';
                        uploadIcon.style.display = 'none'; // Hide icon when image is present
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Edit Image Preview
        const editImageUpload = document.getElementById('editImageUpload');
        if (editImageUpload) {
            editImageUpload.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    const file = e.target.files[0];
                    document.getElementById('editFileName').textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        document.getElementById('editUploadPreview').src = event.target.result;
                        document.getElementById('editImagePreviewContainer').style.display = 'block';
                        document.getElementById('editUploadIcon').style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Initialize Quill for Announcement Summary
        const summaryEditor = new Quill('#summaryEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['clean']
                ]
            }
        });

        const editSummaryEditor = new Quill('#editSummaryEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['clean']
                ]
            }
        });

        // Sync Quill content on form submit
        const postForm = document.querySelector('form[enctype="multipart/form-data"]:not(#editForm)');
        if (postForm) {
            postForm.onsubmit = function() {
                document.getElementById('summaryInput').value = summaryEditor.root.innerHTML;
            };
        }

        const editForm = document.getElementById('editForm');
        if (editForm) {
            editForm.onsubmit = function() {
                document.getElementById('editSummaryInput').value = editSummaryEditor.root.innerHTML;
            };
        }
    </script>
</body>
</html>
