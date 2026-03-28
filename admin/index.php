<?php
$page_title = 'Dashboard';
include __DIR__ . '/includes/header.php';

// ── Stats ──────────────────────────────────────────────────────────────────
$total_users = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users"))['c'];
$total_movies = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM movies"))['c'];
$total_watchlist = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM watchlist"))['c'];
$total_watched = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM watched"))['c'];
$total_ratings = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM ratings"))['c'];
$avg_rating = round((float) mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(rating) a FROM ratings"))['a'], 1);

// ── Genre popularity ────────────────────────────────────────────────────────
$genre_res = mysqli_query(
    $conn,
    "SELECT m.genre, COUNT(*) as total
     FROM (
         SELECT movie_id FROM watched
         UNION ALL
         SELECT movie_id FROM watchlist
     ) sub
     JOIN movies m ON sub.movie_id = m.id
     GROUP BY m.genre ORDER BY total DESC LIMIT 7"
);

$genres_data = [];
while ($r = mysqli_fetch_assoc($genre_res))
    $genres_data[] = $r;
$max_genre = $genres_data[0]['total'] ?? 1;

// ── Recent users ────────────────────────────────────────────────────────────
$recent_users_res = mysqli_query(
    $conn,
    "SELECT u.id, u.username, u.email, u.created_at,
            COUNT(DISTINCT w.id) watched_count,
            COUNT(DISTINCT wl.id) wl_count
     FROM users u
     LEFT JOIN watched w ON w.user_id = u.id
     LEFT JOIN watchlist wl ON wl.user_id = u.id
     GROUP BY u.id ORDER BY u.created_at DESC LIMIT 6"
);

// ── Recently added movies ───────────────────────────────────────────────────
$recent_movies_res = mysqli_query(
    $conn,
    "SELECT * FROM movies ORDER BY id DESC LIMIT 6"
);
?>

<!-- STATS ROW -->
<div class="stats-row">
    <div class="stat-card gold">
        <div class="stat-icon">👥</div>
        <div class="stat-value">
            <?php echo $total_users; ?>
        </div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon">🎬</div>
        <div class="stat-value">
            <?php echo $total_movies; ?>
        </div>
        <div class="stat-label">Total Movies</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">👁️</div>
        <div class="stat-value">
            <?php echo $total_watched; ?>
        </div>
        <div class="stat-label">Times Watched</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon">📋</div>
        <div class="stat-value">
            <?php echo $total_watchlist; ?>
        </div>
        <div class="stat-label">Watchlist Adds</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon">⭐</div>
        <div class="stat-value">
            <?php echo $total_ratings; ?>
        </div>
        <div class="stat-label">Ratings Given</div>
    </div>
    <div class="stat-card crimson">
        <div class="stat-icon">📊</div>
        <div class="stat-value">
            <?php echo $avg_rating ?: '–'; ?>
        </div>
        <div class="stat-label">Avg Rating</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px;">

    <!-- Genre Popularity Chart -->
    <div class="admin-form-card">
        <div class="admin-section-header" style="margin-bottom:20px;">
            <h2>🏆 Popular Genres</h2>
        </div>
        <?php if (empty($genres_data)): ?>
            <p class="text-muted">No activity data yet.</p>
        <?php else: ?>
            <div class="genre-bar">
                <?php foreach ($genres_data as $gd): ?>
                    <?php $pct = round(($gd['total'] / $max_genre) * 100); ?>
                    <div class="genre-bar-item">
                        <div class="genre-bar-label">
                            <span class="genre-name">
                                <?php echo htmlspecialchars($gd['genre']); ?>
                            </span>
                            <span class="genre-count">
                                <?php echo $gd['total']; ?> interactions
                            </span>
                        </div>
                        <div class="genre-bar-track">
                            <div class="genre-bar-fill" style="width:<?php echo $pct; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Movies -->
    <div class="admin-form-card">
        <div class="admin-section-header" style="margin-bottom:16px;">
            <h2>🎬 Recent Movies</h2>
            <a href="/cinetex/admin/movies.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="admin-table-wrap" style="border:none;">
            <table class="admin-table">
                <tbody>
                    <?php while ($m = mysqli_fetch_assoc($recent_movies_res)): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600;font-size:13px;">
                                    <?php echo htmlspecialchars($m['title']); ?>
                                </div>
                                <div style="font-size:11px;color:var(--text-muted);">
                                    <?php echo $m['release_year']; ?>
                                </div>
                            </td>
                            <td><span class="badge badge-genre">
                                    <?php echo htmlspecialchars($m['genre']); ?>
                                </span></td>
                            <td style="text-align:right;"><span style="color:var(--admin-gold);font-weight:700;">⭐
                                    <?php echo $m['rating']; ?>
                                </span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Recent Users Table -->
<div class="admin-section-header">
    <h2>👥 Recent Users</h2>
    <a href="/cinetex/admin/users.php" class="btn btn-outline btn-sm">View All Users</a>
</div>
<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Watched</th>
                <th>Watchlist</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($u = mysqli_fetch_assoc($recent_users_res)): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div
                                style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#e8b400,#f5cc30);color:#000;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;">
                                <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                            </div>
                            <span style="font-weight:600;">
                                <?php echo htmlspecialchars($u['username']); ?>
                            </span>
                        </div>
                    </td>
                    <td class="td-muted">
                        <?php echo htmlspecialchars($u['email']); ?>
                    </td>
                    <td class="td-muted">
                        <?php echo date('M d, Y', strtotime($u['created_at'])); ?>
                    </td>
                    <td><span class="badge badge-info">
                            <?php echo $u['watched_count']; ?>
                        </span></td>
                    <td><span class="badge badge-info">
                            <?php echo $u['wl_count']; ?>
                        </span></td>
                    <td>
                        <a href="/cinetex/admin/users.php?highlight=<?php echo $u['id']; ?>"
                            class="btn btn-outline btn-xs">View</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>