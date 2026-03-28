<?php
$page_title = 'My Profile';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

// User info
$u_res = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id LIMIT 1");
$user = mysqli_fetch_assoc($u_res);

// Stats
$watched_count = (int) mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as c FROM watched WHERE user_id=$user_id"
))['c'];
$watchlist_count = (int) mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) as c FROM watchlist WHERE user_id=$user_id"
))['c'];

$avg_res = mysqli_query($conn, "SELECT AVG(rating) as avg_r FROM ratings WHERE user_id=$user_id");
$avg_rating = round((float) mysqli_fetch_assoc($avg_res)['avg_r'], 1);

// Favorite genre (most-watched)
$fav_res = mysqli_query(
    $conn,
    "SELECT m.genre, COUNT(*) as cnt FROM watched w
     JOIN movies m ON w.movie_id = m.id
     WHERE w.user_id=$user_id GROUP BY m.genre ORDER BY cnt DESC LIMIT 1"
);
$fav_row = mysqli_fetch_assoc($fav_res);
$fav_genre = $fav_row ? $fav_row['genre'] : 'N/A';

// Recently watched
$rw_res = mysqli_query(
    $conn,
    "SELECT w.watched_at, m.*, r.rating as user_rating
     FROM watched w
     JOIN movies m ON w.movie_id = m.id
     LEFT JOIN ratings r ON r.movie_id = m.id AND r.user_id=$user_id
     WHERE w.user_id=$user_id ORDER BY w.watched_at DESC LIMIT 6"
);
$recently_watched = [];
while ($row = mysqli_fetch_assoc($rw_res))
    $recently_watched[] = $row;

// Watchlist preview
$wl_res = mysqli_query(
    $conn,
    "SELECT w.added_at, m.* FROM watchlist w
     JOIN movies m ON w.movie_id = m.id
     WHERE w.user_id=$user_id ORDER BY w.added_at DESC LIMIT 6"
);
$wl_preview = [];
while ($row = mysqli_fetch_assoc($wl_res))
    $wl_preview[] = $row;

$initials = strtoupper(substr($user['username'], 0, 1));
$member_since = date('F Y', strtotime($user['created_at']));
?>

<!-- Profile Header -->
<div class="profile-header">
    <div class="profile-avatar-wrapper">
        <div class="profile-avatar-initials">
            <?php echo htmlspecialchars($initials); ?>
        </div>
    </div>
    <div class="profile-name">
        <h2>
            <?php echo htmlspecialchars($user['username']); ?>
        </h2>
        <p>
            <?php echo htmlspecialchars($user['email']); ?>
        </p>
        <span class="profile-joined">🗓 Member since
            <?php echo $member_since; ?>
        </span>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🎬</div>
        <div class="stat-value">
            <?php echo $watched_count; ?>
        </div>
        <div class="stat-label">Movies Watched</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-value">
            <?php echo $watchlist_count; ?>
        </div>
        <div class="stat-label">In Watchlist</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⭐</div>
        <div class="stat-value">
            <?php echo $avg_rating > 0 ? $avg_rating : '—'; ?>
        </div>
        <div class="stat-label">Avg. Rating Given</div>
    </div>
</div>

<!-- Favorite Genre banner -->
<?php if ($fav_genre !== 'N/A'): ?>
    <div
        style="margin:0 60px 10px;padding:18px 24px;background:linear-gradient(135deg,rgba(232,180,0,0.08),rgba(192,57,43,0.05));border:1px solid rgba(232,180,0,0.2);border-radius:var(--radius-md);display:flex;align-items:center;gap:14px;">
        <span style="font-size:28px;">🏆</span>
        <div>
            <div
                style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:3px;">
                Favorite Genre</div>
            <div style="font-size:18px;font-weight:700;font-family:'Outfit',sans-serif;">
                <?php echo htmlspecialchars($fav_genre); ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Recently Watched -->
<section class="section">
    <div class="section-header">
        <h2 class="section-title"><span class="genre-dot"></span> 🎬 Recently Watched</h2>
        <?php if (!empty($recently_watched)): ?>
            <a href="watchlist.php" class="section-see-all">View Watchlist →</a>
        <?php endif; ?>
    </div>

    <?php if (empty($recently_watched)): ?>
        <div class="empty-state" style="padding:40px;">
            <div class="empty-icon">🎬</div>
            <h3>No movies watched yet</h3>
            <p>Mark movies as watched from the movie page.</p>
            <a href="index.php" class="btn btn-primary btn-sm">Browse Movies</a>
        </div>
    <?php else: ?>
        <div class="movies-scroll">
            <?php foreach ($recently_watched as $m): ?>
                <div class="movie-card" onclick="window.location='movie.php?id=<?php echo $m['id']; ?>'">
                    <div class="movie-card-poster-placeholder">🎬</div>
                    <span class="movie-card-genre-badge">
                        <?php echo htmlspecialchars($m['genre']); ?>
                    </span>
                    <div class="movie-card-overlay">
                        <div class="movie-card-title">
                            <?php echo htmlspecialchars($m['title']); ?>
                        </div>
                        <div class="movie-card-meta">
                            <?php if ($m['user_rating']): ?>
                                <span style="color:var(--gold);">★
                                    <?php echo $m['user_rating']; ?>/5
                                </span>
                            <?php else: ?>
                                <span>
                                    <?php echo $m['release_year']; ?>
                                </span>
                            <?php endif; ?>
                            <span class="movie-card-rating">⭐
                                <?php echo $m['rating']; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Watchlist Preview -->
<section class="section" style="border-top:1px solid var(--border-glass);">
    <div class="section-header">
        <h2 class="section-title"><span class="genre-dot"></span> 📋 Watchlist Preview</h2>
        <a href="watchlist.php" class="section-see-all">Full Watchlist →</a>
    </div>

    <?php if (empty($wl_preview)): ?>
        <div class="empty-state" style="padding:40px;">
            <div class="empty-icon">📋</div>
            <h3>Nothing saved yet</h3>
            <p>Browse movies and click "Add to Watchlist" to save them here.</p>
            <a href="index.php" class="btn btn-secondary btn-sm">Browse Movies</a>
        </div>
    <?php else: ?>
        <div class="movies-scroll">
            <?php foreach ($wl_preview as $m): ?>
                <div class="movie-card" onclick="window.location='movie.php?id=<?php echo $m['id']; ?>'">
                    <div class="movie-card-poster-placeholder">🎬</div>
                    <span class="movie-card-genre-badge">
                        <?php echo htmlspecialchars($m['genre']); ?>
                    </span>
                    <div class="movie-card-overlay">
                        <div class="movie-card-title">
                            <?php echo htmlspecialchars($m['title']); ?>
                        </div>
                        <div class="movie-card-meta">
                            <span>
                                <?php echo $m['release_year']; ?>
                            </span>
                            <span class="movie-card-rating">⭐
                                <?php echo $m['rating']; ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>