<?php
// Start session
session_start();

// Authentication check for residents
// if (!isset($_SESSION['resident_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

// Get the current section from URL parameter, default to 'home'
$section = isset($_GET['section']) ? $_GET['section'] : 'home';

// Define section titles for residents
$sectionTitles = [
    'home' => 'Home',
    'profile' => 'My Profile',
    'resources' => 'Resources',
    'alerts' => 'Alerts & Emergency',
    'notifications' => 'Notifications',
    'messages' => 'Messages',
    'announcements' => 'Announcements',
    'settings' => 'Settings',
];

$pageTitle = isset($sectionTitles[$section]) ? $sectionTitles[$section] : 'Home';

// Function to load resident content files
function loadResidentContent($section) {
    $contentFile = '';
    
    switch($section) {
        case 'home':
            $contentFile = '../../modules/users/home.php';
            break;
        case 'profile':
            $contentFile = '../../modules/users/profile.php';
            break;
        case 'resources':
            $contentFile = '../../modules/users/resources.php';
            break;
        case 'alerts':
            $contentFile = '../../modules/users/alerts.php';
            break;
        case 'notifications':
            $contentFile = '../../modules/users/notifications.php';
            break;
        case 'messages':
            $contentFile = '../../modules/users/messages.php';
            break;
        case 'announcements':
            $contentFile = '../../modules/users/announcements.php';
            break;
        case 'settings':
            $contentFile = '../../modules/users/settings.php';
            break;
        default:
            echo '<div class="container py-5">
                    <div class="text-center">
                        <h2 class="text-muted">
                            ' . htmlspecialchars($section) . ' - Coming Soon
                        </h2>
                    </div>
                </div>';
            return;
    }
    
    if (file_exists($contentFile)) {
        include($contentFile);
    } else {
        echo '<div class="container py-5">
                <div class="text-center">
                    <h2 class="text-muted">Content not found</h2>
                    <p>The requested page could not be loaded.</p>
                </div>
            </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#2563eb">
    <title>LocalLoop PH - Resident Portal</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Your CSS files -->
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/user-styles.css">
    <link rel="stylesheet" href="../../css/profile.css">
    <link rel="stylesheet" href="../../css/resources.css">
    <link rel="stylesheet" href="../../css/alert.css">
    <link rel="stylesheet" href="../../css/notification.css">
    <link rel="stylesheet" href="../../css/homepage.css">
</head>
<body class="user-app">
    <div class="app-container">
        <div class="main-wrapper" style="margin-left: 0;">
            <!-- Header -->
            <div id="header-container">
                <?php include('../../partials/user-header.php'); ?>
            </div>
            
            <!-- Page Title (optional, can be hidden on mobile) -->
            <div class="page-header d-none d-md-block">
                <div class="container">
                    <h1 id="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                </div>
            </div>
            
            <!-- Main Content -->
            <div id="content-container">
                <?php loadResidentContent($section); ?>
            </div>
            
            <!-- Footer (if needed) -->
            <div id="footer-container">
                <?php 
                // Optionally include footer
                // include('../../partials/resident-footer.php'); 
                ?>
            </div>
        </div>
        
        <!-- Mobile Bottom Navigation -->
        <div id="mobile-nav-container">
            <?php include('../../partials/user-mobile-nav.php'); ?>
        </div>
    </div>

    <!-- Modals -->
    <div id="modal-container">
        <?php 
        // Include common modals
        if (file_exists('../../modals/resident-modals.php')) {
            include('../../modals/resident-modals.php');
        }
        ?>
    </div>

    <!-- Section-specific modals -->
    <?php if ($section === 'profile'): ?>
    <div id="profile-modal-container">
        <?php 
        if (file_exists('../../modals/profile-modals.php')) {
            include('../../modals/profile-modals.php');
        }
        ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'resources'): ?>
    <div id="resource-modal-container">
        <?php 
        if (file_exists('../../modals/resource-modals.php')) {
            include('../../modals/resource-modals.php');
        }
        ?>
    </div>
    <?php endif; ?>

    <?php if ($section === 'alerts'): ?>
    <div id="alert-modal-container">
        <?php 
        if (file_exists('../../modals/alert-modals.php')) {
            include('../../modals/alert-modals.php');
        }
        ?>
    </div>
    <?php endif; ?>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Your JavaScript file -->
    <script>
        // Pass current section to JavaScript
        const currentSection = '<?php echo $section; ?>';
    </script>
    <script src="../../js/user-script.js"></script>
</body>
</html>