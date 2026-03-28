<?php
$page_title = 'Recommendations';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

// ── Step 1: Find all genres the user has rated ≥ 3 stars, ordered by avg ──
$genre_res = mysqli_query(
    $conn,
    "SELECT m.genre,
            AVG(r.rating) AS avg_rating,
            COUNT(*) AS rated_count
     FROM ratings r
     JOIN movies m ON r.movie_id = m.id
     WHERE r.user_id = $user_id
       AND r.rating >= 3
     GROUP BY m.genre
     ORDER BY avg_rating DESC, rated_count DESC"
);

$preferred_genres = [];
while ($row = mysqli_fetch_assoc($genre_res)) {
    $preferred_genres[] = $row;
}

// ── Step 2: For each preferred genre, fetch 5-6 movies not yet rated ──────
$recommendations_by_genre = [];

foreach ($preferred_genres as $pg) {
    $g_esc = mysqli_real_escape_string($conn, $pg['genre']);
    $rec_res = mysqli_query(
        $conn,
        "SELECT m.*
         FROM movies m
         WHERE m.genre = '$g_esc'
           AND m.id NOT IN (
               SELECT movie_id FROM ratings WHERE user_id = $user_id
           )
           AND m.id NOT IN (
               SELECT movie_id FROM watched WHERE user_id = $user_id
           )
         ORDER BY m.rating DESC
         LIMIT 6"
    );

    $recs = [];
    while ($r = mysqli_fetch_assoc($rec_res))
        $recs[] = $r;

    if (!empty($recs)) {
        $recommendations_by_genre[] = [
            'genre' => $pg['genre'],
            'avg_rating' => round($pg['avg_rating'], 1),
            'rated_count' => $pg['rated_count'],
            'movies' => $recs
        ];
    }
}

// ── Step 3: Rated movies summary for sidebar ──────────────────────────────
$rated_res = mysqli_query(
    $conn,
    "SELECT m.title, m.genre, r.rating
     FROM ratings r
     JOIN movies m ON r.movie_id = m.id
     WHERE r.user_id = $user_id
       AND r.rating >= 3
     ORDER BY r.rating DESC, r.rated_at DESC
     LIMIT 10"
);

$rated_movies = [];
while ($r = mysqli_fetch_assoc($rated_res))
    $rated_movies[] = $r;

$genre_icons = [
    'Action' => '💥',
    'Comedy' => '😂',
    'Drama' => '🎭',
    'Sci-Fi' => '🚀',
    'Horror' => '👻',
    'Romance' => '💕',
    'Thriller' => '🔪'
];

$total_recommendations = array_sum(array_map(fn($g) => count($g['movies']), $recommendations_by_genre));
?>

<div class="page-header">
    <h1>🎯 Your Recommendations</h1>
    <p>Personalized picks based on your ratings</p>
</div>

<?php if (empty($preferred_genres)): ?>
    <!-- No ratings yet — prompt the user -->
    <section class="section">
        <div class="empty-state" style="padding:80px 40px;">
            <div class="empty-icon">⭐</div>
            <h3>No recommendations yet</h3>
            <p style="max-width:420px;margin:0 auto 24px;">
                Rate some movies <strong>3 stars or higher</strong> to unlock personalized genre-based recommendations!
            </p>
            <a href="index.php" class="btn btn-primary">Browse Movies &amp; Rate Them</a>
        </div>
    </section>

<?php else: ?>

    <!-- Stats bar -->
    <div style="padding:24px 60px 0;display:flex;gap:20px;flex-wrap:wrap;">
        <div
            style="background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:16px 24px;display:flex;align-items:center;gap:12px;">
            <span style="font-size:24px;">🎭</span>
            <div>
                <div style="font-size:20px;font-weight:800;font-family:'Outfit',sans-serif;color:var(--gold);">
                    <?php echo count($preferred_genres); ?>
                </div>
                <div style="font-size:12px;color:var(--text-muted);">Preferred Genres</div>
            </div>
        </div>
        <div
            style="background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:16px 24px;display:flex;align-items:center;gap:12px;">
            <span style="font-size:24px;">🎬</span>
            <div>
                <div style="font-size:20px;font-weight:800;font-family:'Outfit',sans-serif;color:var(--gold);">
                    <?php echo $total_recommendations; ?>
                </div>
                <div style="font-size:12px;color:var(--text-muted);">Movies Recommended</div>
            </div>
        </div>
        <div
            style="background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:16px 24px;display:flex;align-items:center;gap:12px;">
            <span style="font-size:24px;">📊</span>
            <div>
                <div style="font-size:20px;font-weight:800;font-family:'Outfit',sans-serif;color:var(--gold);">
                    <?php echo count($rated_movies); ?>+
                </div>
                <div style="font-size:12px;color:var(--text-muted);">Movies You Rated</div>
            </div>
        </div>
    </div>

    <!-- Rating basis banner -->
    <div
        style="margin:24px 60px 0;padding:20px 28px;background:linear-gradient(135deg,rgba(232,180,0,0.08),rgba(192,57,43,0.05));border:1px solid rgba(232,180,0,0.2);border-radius:var(--radius-md);">
        <div
            style="font-size:13px;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">
            📈 Based on your ratings (≥ 3 ⭐)</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <?php foreach ($preferred_genres as $pg):
                $icon = $genre_icons[$pg['genre']] ?? '🎬';
                ?>
                <span
                    style="background:var(--bg-card);border:1px solid var(--border-glass);padding:6px 14px;border-radius:40px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;">
                    <?php echo $icon; ?>
                    <?php echo htmlspecialchars($pg['genre']); ?>
                    <span style="color:var(--gold);">★
                        <?php echo $pg['avg_rating']; ?>
                    </span>
                    <span style="color:var(--text-muted);font-size:11px;">(
                        <?php echo $pg['rated_count']; ?> rated)
                    </span>
                </span>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recommendations by genre -->
    <?php foreach ($recommendations_by_genre as $section):
        $icon = $genre_icons[$section['genre']] ?? '🎬';
        ?>
        <section class="section" style="border-top:1px solid var(--border-glass);margin-top:10px;">
            <div class="section-header" style="margin-bottom:10px;">
                <div>
                    <h2 class="section-title">
                        <span class="genre-dot"></span>
                        <?php echo $icon; ?>
                        <?php echo htmlspecialchars($section['genre']); ?> For You
                    </h2>
                    <p style="font-size:13px;color:var(--text-muted);margin-top:6px;">
                        According to your rating (avg ⭐
                        <?php echo $section['avg_rating']; ?>), you may like these
                        <?php echo htmlspecialchars($section['genre']); ?> movies
                    </p>
                </div>
                <a href="index.php" class="section-see-all">Browse All →</a>
            </div>

            <div class="movies-scroll">
                <?php foreach ($section['movies'] as $m): ?>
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

            <!-- "You may like" label under each section -->
            <div
                style="margin-top:14px;padding:12px 16px;background:rgba(232,180,0,0.05);border-left:3px solid var(--gold);border-radius:0 var(--radius-sm) var(--radius-sm) 0;font-size:13px;color:var(--text-secondary);">
                💡 <strong>Why these?</strong> You rated
                <?php echo $section['rated_count']; ?>
                <?php echo htmlspecialchars($section['genre']); ?> movie
                <?php echo $section['rated_count'] > 1 ? 's' : ''; ?> highly — here are more you haven't seen yet.
            </div>
        </section>
    <?php endforeach; ?>

    <?php if (!empty($rated_movies)): ?>
        <!-- Your rated movies sidebar -->
        <section class="section" style="border-top:1px solid var(--border-glass);">
            <h2 class="section-title" style="margin-bottom:20px;">
                <span class="genre-dot"></span> ⭐ Movies You've Rated Highly
            </h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px;">
                <?php foreach ($rated_movies as $rm): ?>
                    <div
                        style="background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:14px 16px;display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <div style="font-size:14px;font-weight:600;font-family:'Outfit',sans-serif;margin-bottom:3px;">
                                <?php echo htmlspecialchars($rm['title']); ?>
                            </div>
                            <div style="font-size:11px;color:var(--gold);text-transform:uppercase;letter-spacing:0.5px;">
                                <?php echo htmlspecialchars($rm['genre']); ?>
                            </div>
                        </div>
                        <div style="font-size:18px;font-weight:800;color:var(--gold);font-family:'Outfit',sans-serif;">
                            <?php echo $rm['rating']; ?>★
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>