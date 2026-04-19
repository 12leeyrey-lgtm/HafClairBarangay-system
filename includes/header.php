<?php
require_once __DIR__ . '/config.php';
requireLogin();
$current_user = getCurrentUser();
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Barangay Sikatuna - Information Management System'; ?></title>
    <link rel="stylesheet" href="/barangay-system/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-landmark"></i>
                </div>
                <h2>Barangay Sikatuna</h2>
                <p>Guipos, Zamboanga Del Sur</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="/barangay-system/index.php" class="nav-item <?php echo $current_page === 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="nav-section">Information</div>
                
                <a href="/barangay-system/officials.php" class="nav-item <?php echo $current_page === 'officials' ? 'active' : ''; ?>">
                    <i class="fas fa-users-cog"></i>
                    <span>Barangay Officials</span>
                </a>
                
                <a href="/barangay-system/puroks.php" class="nav-item <?php echo $current_page === 'puroks' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Purok Information</span>
                </a>
                
                <a href="/barangay-system/demographics.php" class="nav-item <?php echo $current_page === 'demographics' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Demographics</span>
                </a>
                
                <a href="/barangay-system/organizations.php" class="nav-item <?php echo $current_page === 'organizations' ? 'active' : ''; ?>">
                    <i class="fas fa-people-carry"></i>
                    <span>Organizations</span>
                </a>
                
                <div class="nav-section">Services</div>
                
                <a href="/barangay-system/certificates/index.php" class="nav-item <?php echo $current_page === 'index' && strpos($_SERVER['REQUEST_URI'], 'certificates') ? 'active' : ''; ?>">
                    <i class="fas fa-certificate"></i>
                    <span>Certificates</span>
                </a>
                
                <a href="/barangay-system/blotter/index.php" class="nav-item <?php echo $current_page === 'index' && strpos($_SERVER['REQUEST_URI'], 'blotter') ? 'active' : ''; ?>">
                    <i class="fas fa-file-alt"></i>
                    <span>Blotter Records</span>
                </a>
                
                <div class="nav-section">Directory</div>
                
                <a href="/barangay-system/tanod.php" class="nav-item <?php echo $current_page === 'tanod' ? 'active' : ''; ?>">
                    <i class="fas fa-shield-alt"></i>
                    <span>Barangay Tanod</span>
                </a>
                
                <a href="/barangay-system/lupon.php" class="nav-item <?php echo $current_page === 'lupon' ? 'active' : ''; ?>">
                    <i class="fas fa-balance-scale"></i>
                    <span>Lupong Tagapamayapa</span>
                </a>
                
                <a href="/barangay-system/health-workers.php" class="nav-item <?php echo $current_page === 'health-workers' ? 'active' : ''; ?>">
                    <i class="fas fa-heartbeat"></i>
                    <span>Health Workers</span>
                </a>
                
                <a href="/barangay-system/schools.php" class="nav-item <?php echo $current_page === 'schools' ? 'active' : ''; ?>">
                    <i class="fas fa-school"></i>
                    <span>Schools</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <header class="top-bar">
                <div class="top-bar-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><?php echo $page_title ?? 'Dashboard'; ?></h1>
                </div>
                
                <div class="top-bar-right">
                    <div class="user-menu">
                        <button class="user-btn" id="userMenuBtn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($current_user['full_name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-info">
                                <p class="user-name"><?php echo htmlspecialchars($current_user['full_name']); ?></p>
                                <p class="user-role"><?php echo ucfirst($current_user['role']); ?></p>
                            </div>
                            <a href="/barangay-system/logout.php" class="dropdown-item">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="page-content">
