<?php
require_once __DIR__ . '/auth.php';
requireAuth();

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$userName = $_SESSION['full_name'] ?? 'User';
$initials = implode('', array_map(function($word) { return strtoupper($word[0]); }, explode(' ', $userName)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Dashboard'; ?> - NextStep</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=PT+Sans:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Responsive Design - Works on all laptop sizes */
        @media (max-width: 1024px) {
            .sidebar {
                width: 14rem;
            }
            .content {
                padding: 1rem !important;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -16rem;
                top: 0;
                bottom: 0;
                z-index: 1000;
                transition: left 0.3s;
            }
            .sidebar.open {
                left: 0;
            }
            .mobile-menu-btn {
                display: block !important;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
        }
        
        .sidebar {
            width: 16rem;
            background: hsl(210 40% 93%);
            border-right: 1px solid hsl(210 30% 88%);
            display: flex;
            flex-direction: column;
        }
        .sidebar-menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            margin-bottom: 0.25rem;
            border-radius: 0.5rem;
            text-decoration: none;
            color: hsl(210 15% 15%);
            transition: all 0.2s;
        }
        .sidebar-menu-item:hover {
            background: hsl(210 20% 91%);
        }
        .sidebar-menu-item.active {
            background: hsl(207 79% 68%);
            color: hsl(207 100% 98%);
        }
        .dashboard-container {
            display: flex;
            height: 100vh;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 1rem;
            background: hsl(210 50% 95%);
            border-bottom: 1px solid hsl(210 30% 90%);
        }
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: hsl(210 100% 97%);
        }
        .dropdown { position: relative; }
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            background: white;
            min-width: 10rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid hsl(210 20% 88%);
            border-radius: 0.5rem;
            z-index: 1000;
        }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            text-decoration: none;
            color: hsl(210 15% 15%);
            display: block;
        }
        .dropdown-item:hover {
            background: hsl(210 20% 91%);
        }
        .avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 9999px;
            background: hsl(207 79% 68%);
            color: hsl(207 100% 98%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="flex items-center gap-2 px-2 py-4" style="border-bottom: 1px solid hsl(210 30% 88%)">
                <i data-lucide="graduation-cap" style="width: 1.5rem; height: 1.5rem; color: hsl(207 79% 68%)"></i>
                <span class="text-lg font-semibold">NextStep</span>
            </div>
            <div style="flex: 1; padding: 0.5rem; overflow-y: auto;">
                <a href="/dashboard/index.php" class="sidebar-menu-item <?php echo $currentPage == 'index' ? 'active' : ''; ?>" data-testid="link-dashboard">
                    <i data-lucide="layout-dashboard" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/dashboard/profile.php" class="sidebar-menu-item <?php echo $currentPage == 'profile' ? 'active' : ''; ?>" data-testid="link-my-profile">
                    <i data-lucide="user" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>My Profile</span>
                </a>
                <a href="/dashboard/applications.php" class="sidebar-menu-item <?php echo $currentPage == 'applications' ? 'active' : ''; ?>" data-testid="link-applications">
                    <i data-lucide="file-text" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Applications</span>
                </a>
                <a href="/dashboard/universities.php" class="sidebar-menu-item <?php echo $currentPage == 'universities' ? 'active' : ''; ?>" data-testid="link-universities">
                    <i data-lucide="building-2" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Universities</span>
                </a>
                <a href="/dashboard/colleges.php" class="sidebar-menu-item <?php echo $currentPage == 'colleges' ? 'active' : ''; ?>" data-testid="link-colleges">
                    <i data-lucide="school" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Colleges</span>
                </a>
                <a href="/dashboard/essay-helper.php" class="sidebar-menu-item <?php echo $currentPage == 'essay-helper' ? 'active' : ''; ?>" data-testid="link-essay-helper">
                    <i data-lucide="pen-tool" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Essay Helper</span>
                </a>
                <a href="/dashboard/documents.php" class="sidebar-menu-item <?php echo $currentPage == 'documents' ? 'active' : ''; ?>" data-testid="link-my-documents">
                    <i data-lucide="folder-open" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>My Documents</span>
                </a>
            </div>
            <div style="padding: 1rem; border-top: 1px solid hsl(210 30% 88%)">
                <a href="#" onclick="logout(); return false;" class="sidebar-menu-item" data-testid="button-logout">
                    <i data-lucide="log-out" style="width: 1.25rem; height: 1.25rem;"></i>
                    <span>Log Out</span>
                </a>
            </div>
        </div>

        <div class="main-content">
            <div class="header">
                <button class="mobile-menu-btn" onclick="toggleSidebar()" style="display: none; margin-right: auto; padding: 0.5rem; border: none; background: none; cursor: pointer;">
                    <i data-lucide="menu" style="width: 1.5rem; height: 1.5rem;"></i>
                </button>
                <div class="dropdown">
                    <div class="avatar" data-testid="button-user-menu"><?php echo $initials; ?></div>
                    <div class="dropdown-content">
                        <a href="/dashboard/profile.php" class="dropdown-item" data-testid="menu-profile">Profile</a>
                        <a href="#" onclick="logout(); return false;" class="dropdown-item" data-testid="menu-logout">Log out</a>
                    </div>
                </div>
            </div>
            <div class="content">
