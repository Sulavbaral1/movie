<?php
$page_title = 'Home';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Thriller'];

// ── Featured / hero movie (highest-rated unwatched by user) ──────────────────
$hero_res = mysqli_query(
    $conn,
    "SELECT m.* FROM movies m
     WHERE m.id NOT IN (SELECT movie_id FROM watched WHERE user_id='$user_id')
     ORDER BY m.rating DESC LIMIT 1"
);
$hero = mysqli_fetch_assoc($hero_res);
if (!$hero) {
    // fallback: just top-rated movie
    $hero_res = mysqli_query($conn, "SELECT * FROM movies ORDER BY rating DESC LIMIT 1");
    $hero = mysqli_fetch_assoc($hero_res);
}

// ── Content-based recommendations ───────────────────────────────────────────
// 1. Get genres user has rated ≥ 4 → if none, use watchlist genres → if none, use top overall
$rec_movies = [];
$rec_label = '';

$rated_genres = mysqli_query(
    $conn,
    "SELECT m.genre, AVG(r.rating) as avg_r, COUNT(*) as cnt
     FROM ratings r JOIN movies m ON r.movie_id = m.id
     WHERE r.user_id='$user_id' AND r.rating >= 4
     GROUP BY m.genre ORDER BY avg_r DESC, cnt DESC LIMIT 3"
);

$pref_genres = [];
while ($rg = mysqli_fetch_assoc($rated_genres))
    $pref_genres[] = $rg['genre'];

if (empty($pref_genres)) {
    // fallback: watchlist genres
    $wl_genres = mysqli_query(
        $conn,
        "SELECT m.genre, COUNT(*) as cnt
         FROM watchlist w JOIN movies m ON w.movie_id = m.id
         WHERE w.user_id='$user_id'
         GROUP BY m.genre ORDER BY cnt DESC LIMIT 3"
    );
    while ($wg = mysqli_fetch_assoc($wl_genres))
        $pref_genres[] = $wg['genre'];
    $rec_label = empty($pref_genres) ? 'Top Picks For You' : 'Based on Your Watchlist';
} else {
    $rec_label = 'Because You Love ' . implode(' & ', array_slice($pref_genres, 0, 2));
}

if (!empty($pref_genres)) {
    $genre_in = "'" . implode("','", array_map(fn($g) => mysqli_real_escape_string($conn, $g), $pref_genres)) . "'";
    $rec_res = mysqli_query(
        $conn,
        "SELECT m.* FROM movies m
         WHERE m.genre IN ($genre_in)
           AND m.id NOT IN (SELECT movie_id FROM watched WHERE user_id='$user_id')
           AND m.id NOT IN (SELECT movie_id FROM ratings WHERE user_id='$user_id')
         ORDER BY m.rating DESC LIMIT 5"
    );
    while ($r = mysqli_fetch_assoc($rec_res))
        $rec_movies[] = $r;
}

if (empty($rec_movies)) {
    // ultimate fallback
    $rec_res = mysqli_query(
        $conn,
        "SELECT * FROM movies ORDER BY rating DESC LIMIT 5"
    );
    while ($r = mysqli_fetch_assoc($rec_res))
        $rec_movies[] = $r;
    $rec_label = 'Top Picks For You';
}
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-bg-pattern"></div>
    <?php if ($hero): ?>
        <div class="hero-content">
            <div class="hero-badge">🎬 Featured Film</div>
            <h1><?php echo htmlspecialchars($hero['title']); ?></h1>
            <p><?php echo htmlspecialchars(substr($hero['description'], 0, 160)) . '...'; ?></p>
            <div class="hero-meta">
                <span class="rating">⭐ <?php echo $hero['rating']; ?></span>
                <span>📅 <?php echo $hero['release_year']; ?></span>
                <span>🎭 <?php echo htmlspecialchars($hero['genre']); ?></span>
                <span>⏱ <?php echo $hero['duration_min']; ?> min</span>
            </div>
            <div class="hero-actions">
                <a href="movie.php?id=<?php echo $hero['id']; ?>" class="btn btn-primary">▶ View Details</a>
                <a href="#" class="btn btn-secondary js-add-watchlist" data-id="<?php echo $hero['id']; ?>">+ Add to
                    Watchlist</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- RECOMMENDATIONS -->
<?php if (!empty($rec_movies)): ?>
    <section class="section recommendations-section">
        <div class="section-header">
            <h2 class="section-title">
                <span class="genre-dot"></span>
                <?php echo htmlspecialchars($rec_label); ?>
                <span class="rec-badge">AI PICKS</span>
            </h2>
        </div>
        <div class="movies-scroll">
            <?php foreach ($rec_movies as $m): ?>
                <div class="movie-card" onclick="window.location='movie.php?id=<?php echo $m['id']; ?>'">
                    <div class="movie-card-poster-placeholder">🎬</div>
                    <span class="movie-card-genre-badge"><?php echo htmlspecialchars($m['genre']); ?></span>
                    <div class="movie-card-overlay">
                        <div class="movie-card-title"><?php echo htmlspecialchars($m['title']); ?></div>
                        <div class="movie-card-meta">
                            <span><?php echo $m['release_year']; ?></span>
                            <span class="movie-card-rating">⭐ <?php echo $m['rating']; ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- GENRE SECTIONS -->
<?php foreach ($genres as $genre):
    $g_esc = mysqli_real_escape_string($conn, $genre);
    $g_res = mysqli_query($conn, "SELECT * FROM movies WHERE genre='$g_esc' ORDER BY rating DESC LIMIT 8");
    $g_movies = [];
    while ($gm = mysqli_fetch_assoc($g_res))
        $g_movies[] = $gm;
    if (empty($g_movies))
        continue;

    $genre_icons = [
        'Action' => '💥',
        'Comedy' => '😂',
        'Drama' => '🎭',
        'Sci-Fi' => '🚀',
        'Horror' => '👻',
        'Romance' => '💕',
        'Thriller' => '🔪'
    ];
    $icon = $genre_icons[$genre] ?? '🎬';
    ?>
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">
                <span class="genre-dot"></span>
                <?php echo $icon; ?>     <?php echo $genre; ?>
            </h2>
            <a href="index.php?genre=<?php echo urlencode($genre); ?>" class="section-see-all">See All →</a>
        </div>
        <div class="movies-scroll">
            <?php foreach ($g_movies as $m): ?>
                <div class="movie-card" onclick="window.location='movie.php?id=<?php echo $m['id']; ?>'">
                    <div class="movie-card-poster-placeholder">🎬</div>
                    <span class="movie-card-genre-badge"><?php echo htmlspecialchars($m['genre']); ?></span>
                    <div class="movie-card-overlay">
                        <div class="movie-card-title"><?php echo htmlspecialchars($m['title']); ?></div>
                        <div class="movie-card-meta">
                            <span><?php echo $m['release_year']; ?></span>
                            <span class="movie-card-rating">⭐ <?php echo $m['rating']; ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<script>
    // Add to Watchlist from hero
    document.querySelectorAll('.js-add-watchlist').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.dataset.id;
            fetch('/cinetex/add_watchlist.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `movie_id=${id}`
            })
                .then(r => r.json())
                .then(d => {
                    showToast(d.message, d.success ? 'success' : 'info');
                });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>