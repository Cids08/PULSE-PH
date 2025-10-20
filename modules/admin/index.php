<?php
// Start session if needed
session_start();

// You can add authentication checks here
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

// Get the current section from URL parameter, default to 'dashboard'
$section = isset($_GET['section']) ? $_GET['section'] : 'dashboard';

// Define section titles
$sectionTitles = [
    'dashboard' => 'Dashboard',
    'residents' => 'Resident Management',
    'resources' => 'Resource Management',
    'alerts' => 'Alert & Emergency',
    'communication' => 'Communication & Announcements',
    'users' => 'System Management',
];

$pageTitle = isset($sectionTitles[$section]) ? $sectionTitles[$section] : 'Dashboard';

// Function to include content files
function loadContent($section) {
    $contentFile = '';
    
    switch($section) {
        case 'dashboard':
            $contentFile = '../../modules/admin/dashboard.php';
            break;
        case 'residents':
            $contentFile = '../../modules/admin/resident-management.php';
            break;
        case 'resources':
            $contentFile = '../../modules/admin/resource-management.php';
            break;
        case 'alerts':
            $contentFile = '../../modules/admin/alert-management.php';
            break;
        case 'communication':
            $contentFile = '../../modules/admin/communication-management.php';
            break;
        case 'users':
            $contentFile = '../../modules/admin/system-management.php';
            break;
        default:
            echo '<div class="dashboard-content">
                    <div class="placeholder-content">
                        <h2 style="color: #6b7280; text-align: center; padding: 60px 20px;">
                            ' . htmlspecialchars($section) . ' - Coming Soon
                        </h2>
                    </div>
                </div>';
            return;
    }
    
    if (file_exists($contentFile)) {
        include($contentFile);
    } else {
        echo '<div class="dashboard-content">
                <div class="placeholder-content">
                    <h2 style="color: #6b7280; text-align: center; padding: 60px 20px;">
                        Content not found
                    </h2>
                </div>
            </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalLoop PH - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../../css/styles.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div id="sidebar-container">
            <?php include('../../partials/sidebar.php'); ?>
        </div>
        
        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Header -->
            <div id="header-container">
                <?php include('../../partials/header.php'); ?>
            </div>
            
            <!-- Page Title -->
            <div class="page-header">
                <h1 id="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
            </div>
            
            <!-- Dashboard Content -->
            <div id="content-container">
                <?php loadContent($section); ?>
            </div>
            
            <!-- Footer -->
            <div id="footer-container">
                <?php include('../../partials/footer.php'); ?>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="modal-container">
        <?php include('../../modals/modal.php'); ?>
    </div>

    <!-- Section-specific modals -->
    <?php if ($section === 'residents'): ?>
    <div id="resident-modal-container">
        <?php include('../../modals/resident-modals.php'); ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'resources'): ?>
    <div id="resource-modal-container">
        <?php include('../../modals/resource-modals.php'); ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'alerts'): ?>
    <div id="alert-modal-container">
        <?php include('../../modals/alert-modals.php'); ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'communication'): ?>
    <div id="communication-modal-container">
        <?php include('../../modals/communication-modals.php'); ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'users'): ?>
    <div id="system-modal-container">
        <?php include('../../modals/system-modals.php'); ?>
    </div>
    <?php endif; ?>

    <script src="../../js/script.js"></script>
</body>
</html>