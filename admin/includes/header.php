<?php
// Admin Authentication Guard
// Include this in every admin page (except login)
if (session_status() === PHP_SESSION_NONE)
    session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: /cinetex/admin/login.php");
    exit();
}

require_once __DIR__ . '/../../db.php';

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$admin_initials = strtoupper(substr($admin_username, 0, 1));
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($page_title) ? $page_title . ' — CineTex Admin' : 'CineTex Admin Panel'; ?>
    </title>
    <link rel="stylesheet" href="/cinetex/admin/style.css">
</head>

<body>

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <div class="brand-name">
                    🎬 <span>Cine<span class="tex">Tex</span></span>
                </div>
                <div class="brand-badge">Admin Panel</div>
            </div>

            <div class="sidebar-admin-info">
                <div class="admin-avatar">
                    <?php echo htmlspecialchars($admin_initials); ?>
                </div>
                <div class="admin-info-text">
                    <div class="admin-name">
                        <?php echo htmlspecialchars($admin_username); ?>
                    </div>
                    <div class="admin-role">Administrator</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section-label">Overview</div>
                <a href="/cinetex/admin/index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span> Dashboard
                </a>

                <div class="sidebar-section-label" style="margin-top:12px;">Content</div>
                <a href="/cinetex/admin/movies.php"
                    class="<?php echo $current_page === 'movies.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">🎬</span> Movies
                </a>
                <a href="/cinetex/admin/add_movie.php"
                    class="<?php echo $current_page === 'add_movie.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">➕</span> Add Movie
                </a>

                <div class="sidebar-section-label" style="margin-top:12px;">Users</div>
                <a href="/cinetex/admin/users.php" class="<?php echo $current_page === 'users.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">👥</span> Manage Users
                </a>

                <div class="sidebar-section-label" style="margin-top:12px;">Site</div>
                <a href="/cinetex/index.php" target="_blank">
                    <span class="nav-icon">🌐</span> View Site
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="/cinetex/admin/logout.php">
                    <span class="nav-icon">🚪</span> Logout
                </a>
            </div>
        </aside>

        <!-- MAIN -->
        <div class="admin-main">
            <div class="admin-topbar">
                <div class="topbar-title">
                    <?php echo isset($page_title) ? $page_title : 'Dashboard'; ?>
                </div>
                <div class="topbar-right">
                    <a href="/cinetex/index.php" target="_blank">🌐 View Site</a>
                    <a href="/cinetex/admin/logout.php">🚪 Logout</a>
                </div>
            </div>

            <div class="admin-content">