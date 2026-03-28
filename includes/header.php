<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include_once __DIR__ . '/../db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' — CineTex' : 'CineTex'; ?></title>
    <meta name="description"
        content="CineTex — Your personalized movie recommendation platform. Discover, rate, and curate your perfect watchlist.">
    <link rel="stylesheet" href="/cinetex/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
</head>

<body>

    <nav class="navbar" id="mainNavbar">
        <a href="/cinetex/index.php" class="navbar-brand">
            <span class="brand-cine">Cine</span><span class="brand-tex">Tex</span><span class="brand-dot">·</span>
        </a>

        <div class="navbar-search">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" placeholder="Search movies, genres..." autocomplete="off">
            <div class="search-dropdown" id="searchDropdown"></div>
        </div>

        <nav class="navbar-links">
            <a href="/cinetex/index.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">🏠 Home</a>
            <a href="/cinetex/watchlist.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) === 'watchlist.php' ? 'active' : ''; ?>">📋
                Watchlist</a>
            <a href="/cinetex/recommendations.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) === 'recommendations.php' ? 'active' : ''; ?>">🎯 For
                You</a>
            <a href="/cinetex/profile.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : ''; ?>">👤
                <?php echo htmlspecialchars($_SESSION['username']); ?></a>
            <a href="/cinetex/logout.php" class="btn-logout">🚪 Logout</a>
        </nav>
    </nav>

    <div class="page-wrapper">

        <div class="toast-container" id="toastContainer"></div>

        <script>
            // Navbar scroll effect
            window.addEventListener('scroll', () => {
                document.getElementById('mainNavbar').classList.toggle('scrolled', window.scrollY > 50);
            });

            // AJAX Search
            const searchInput = document.getElementById('searchInput');
            const searchDropdown = document.getElementById('searchDropdown');
            let searchTimeout;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                const q = this.value.trim();
                if (q.length < 2) { searchDropdown.classList.remove('active'); return; }
                searchTimeout = setTimeout(() => {
                    fetch(`/cinetex/search.php?q=${encodeURIComponent(q)}`)
                        .then(r => r.json())
                        .then(data => {
                            if (data.length === 0) {
                                searchDropdown.innerHTML = '<div class="search-no-results">No movies found</div>';
                            } else {
                                // Check if any are fallback results
                                const hasFallback = data.some(m => m.fallback);
                                const hasDirect = data.some(m => !m.fallback);
                                let html = '';
                                if (hasDirect) {
                                    html += data.filter(m => !m.fallback).map(m => `
                                        <div class="search-result-item" onclick="window.location='/cinetex/movie.php?id=${m.id}'">
                                            <div style="width:36px;height:50px;font-size:16px;border-radius:4px;background:linear-gradient(135deg,#1a1a26,#2a2a36);display:flex;align-items:center;justify-content:center;">🎬</div>
                                            <div class="result-info">
                                                <div class="result-title">${m.title}</div>
                                                <div class="result-genre">${m.genre} • ${m.release_year}</div>
                                            </div>
                                        </div>`).join('');
                                }
                                if (hasFallback) {
                                    html += `<div style="padding:6px 14px 4px;font-size:10px;text-transform:uppercase;letter-spacing:1px;color:#5a5a70;border-top:1px solid rgba(255,255,255,0.06);">✨ You might also like</div>`;
                                    html += data.filter(m => m.fallback).map(m => `
                                        <div class="search-result-item" onclick="window.location='/cinetex/movie.php?id=${m.id}'" style="opacity:0.85;">
                                            <div style="width:36px;height:50px;font-size:16px;border-radius:4px;background:linear-gradient(135deg,#1a1a26,#2a2a36);display:flex;align-items:center;justify-content:center;">🎬</div>
                                            <div class="result-info">
                                                <div class="result-title">${m.title}</div>
                                                <div class="result-genre" style="color:#e8b400;">${m.genre} • ${m.release_year} ⭐${m.rating}</div>
                                            </div>
                                        </div>`).join('');
                                }
                                searchDropdown.innerHTML = html;
                            }
                            searchDropdown.classList.add('active');
                        });
                }, 280);
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.navbar-search')) {
                    searchDropdown.classList.remove('active');
                }
            });

            // Toast helper
            function showToast(message, type = 'info') {
                const container = document.getElementById('toastContainer');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                const icons = { success: '✅', error: '❌', info: 'ℹ️' };
                toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
                container.appendChild(toast);
                setTimeout(() => {
                    toast.style.animation = 'toastOut 0.3s ease forwards';
                    setTimeout(() => toast.remove(), 300);
                }, 3500);
            }
        </script>