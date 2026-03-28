<?php
$page_title = 'Movie Details';
include 'includes/header.php';

$user_id  = $_SESSION['user_id'];
$movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$movie_id) {
    echo '<div style="text-align:center;padding:100px;color:#9090a8;">Invalid movie ID.</div>';
    include 'includes/footer.php';
    exit();
}

// Fetch movie
$movie_id_esc = (int)$movie_id;
$res = mysqli_query($conn, "SELECT * FROM movies WHERE id=$movie_id_esc LIMIT 1");
$movie = mysqli_fetch_assoc($res);

if (!$movie) {
    echo '<div style="text-align:center;padding:100px;color:#9090a8;">Movie not found.</div>';
    include 'includes/footer.php';
    exit();
}

// Check watchlist / watched status
$in_wl   = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM watchlist WHERE user_id=$user_id AND movie_id=$movie_id_esc LIMIT 1")) > 0;
$watched = mysqli_num_rows(mysqli_query($conn,
    "SELECT id FROM watched WHERE user_id=$user_id AND movie_id=$movie_id_esc LIMIT 1")) > 0;

// User's rating
$ur_res    = mysqli_query($conn,
    "SELECT rating FROM ratings WHERE user_id=$user_id AND movie_id=$movie_id_esc LIMIT 1");
$user_rating = ($ur_res && mysqli_num_rows($ur_res) > 0) ? (int)mysqli_fetch_assoc($ur_res)['rating'] : 0;

// Similar movies (same genre, content-based, excluding this movie)
$genre_esc = mysqli_real_escape_string($conn, $movie['genre']);
$sim_res   = mysqli_query($conn,
    "SELECT * FROM movies
     WHERE genre='$genre_esc' AND id != $movie_id_esc
     ORDER BY rating DESC LIMIT 5");
$similar   = [];
while ($s = mysqli_fetch_assoc($sim_res)) $similar[] = $s;
?>

<!-- Movie Detail Hero -->
<div class="movie-detail-hero">
    <div class="movie-detail-bg"></div>
    <div class="movie-detail-content">
        <div class="movie-poster-placeholder-lg">🎬</div>

        <div class="movie-info">
            <span class="genre-tag"><?php echo htmlspecialchars($movie['genre']); ?></span>
            <h1><?php echo htmlspecialchars($movie['title']); ?></h1>

            <div class="movie-meta-row">
                <span class="meta-item star-rating">⭐ <?php echo $movie['rating']; ?></span>
                <span class="meta-item">📅 <?php echo $movie['release_year']; ?></span>
                <span class="meta-item">⏱ <?php echo $movie['duration_min']; ?> min</span>
                <span class="meta-item">🎬 <?php echo htmlspecialchars($movie['director']); ?></span>
            </div>

            <p class="movie-description"><?php echo htmlspecialchars($movie['description']); ?></p>

            <div class="movie-detail-row">
                <div class="movie-detail-item">
                    <label>Director</label>
                    <span><?php echo htmlspecialchars($movie['director']); ?></span>
                </div>
                <div class="movie-detail-item">
                    <label>Release Year</label>
                    <span><?php echo $movie['release_year']; ?></span>
                </div>
                <div class="movie-detail-item">
                    <label>Duration</label>
                    <span><?php echo $movie['duration_min']; ?> minutes</span>
                </div>
                <div class="movie-detail-item">
                    <label>Genre</label>
                    <span><?php echo htmlspecialchars($movie['genre']); ?></span>
                </div>
            </div>

            <?php if ($movie['cast_members']): ?>
            <div class="movie-detail-item" style="margin-bottom:24px;">
                <label>Cast</label>
                <span><?php echo htmlspecialchars($movie['cast_members']); ?></span>
            </div>
            <?php endif; ?>

            <div class="movie-actions">
                <?php if (!$watched): ?>
                    <button class="btn btn-primary" id="btnWatched" data-id="<?php echo $movie['id']; ?>">
                        ✔ Mark as Watched
                    </button>
                <?php else: ?>
                    <button class="btn btn-outline" disabled>✔ Already Watched</button>
                <?php endif; ?>

                <?php if (!$in_wl && !$watched): ?>
                    <button class="btn btn-secondary" id="btnWatchlist" data-id="<?php echo $movie['id']; ?>">
                        + Add to Watchlist
                    </button>
                <?php elseif ($in_wl): ?>
                    <button class="btn btn-outline" id="btnRemoveWatchlist" data-id="<?php echo $movie['id']; ?>">
                        ✖ Remove from Watchlist
                    </button>
                <?php endif; ?>

                <a href="index.php" class="btn btn-outline">← Back to Home</a>
            </div>
        </div>
    </div>
</div>

<!-- User Rating Section -->
<section class="section" style="border-top:1px solid var(--border-glass);">
    <h2 class="section-title" style="margin-bottom:20px;">
        <span class="genre-dot"></span> Your Rating
    </h2>
    <div style="background:var(--bg-card);border:1px solid var(--border-glass);border-radius:var(--radius-md);padding:28px;max-width:500px;">
        <p style="color:var(--text-secondary);font-size:14px;margin-bottom:16px;">
            <?php echo $user_rating > 0 ? "You rated this movie {$user_rating}/5." : "Rate this movie:"; ?>
        </p>
        <form id="ratingForm">
            <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">
            <div class="star-input" id="starInput">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>"
                    <?php echo $user_rating === $i ? 'checked' : ''; ?>>
                <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
                <?php endfor; ?>
            </div>
            <button type="submit" class="btn btn-gold btn-sm" style="margin-top:16px;">
                💾 Save Rating
            </button>
        </form>
    </div>
</section>

<!-- Similar Movies -->
<?php if (!empty($similar)): ?>
<section class="section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="genre-dot"></span> More <?php echo htmlspecialchars($movie['genre']); ?> Films You Might Like
        </h2>
    </div>
    <div class="movies-scroll">
        <?php foreach ($similar as $s): ?>
        <div class="movie-card" onclick="window.location='movie.php?id=<?php echo $s['id']; ?>'">
            <div class="movie-card-poster-placeholder">🎬</div>
            <span class="movie-card-genre-badge"><?php echo htmlspecialchars($s['genre']); ?></span>
            <div class="movie-card-overlay">
                <div class="movie-card-title"><?php echo htmlspecialchars($s['title']); ?></div>
                <div class="movie-card-meta">
                    <span><?php echo $s['release_year']; ?></span>
                    <span class="movie-card-rating">⭐ <?php echo $s['rating']; ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Rating Modal (for Mark as Watched) -->
<div class="modal-overlay" id="watchedModal">
    <div class="modal-box">
        <div style="font-size:48px;margin-bottom:12px;">🎬</div>
        <h3>Mark as Watched?</h3>
        <p>Give this movie a rating too!</p>
        <div class="star-input" id="modalStarInput" style="justify-content:center;font-size:36px;">
            <?php for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" id="mstar<?php echo $i; ?>" name="modal_rating" value="<?php echo $i; ?>">
            <label for="mstar<?php echo $i; ?>" title="<?php echo $i; ?> stars">★</label>
            <?php endfor; ?>
        </div>
        <div class="modal-actions">
            <button class="btn btn-primary" id="confirmWatched">✔ Confirm</button>
            <button class="btn btn-outline" id="cancelWatched">Cancel</button>
        </div>
    </div>
</div>

<script>
const movieId = <?php echo $movie['id']; ?>;

// Mark as Watched
const btnWatched = document.getElementById('btnWatched');
const watchedModal = document.getElementById('watchedModal');
const confirmWatched = document.getElementById('confirmWatched');
const cancelWatched = document.getElementById('cancelWatched');

if (btnWatched) {
    btnWatched.addEventListener('click', () => watchedModal.classList.add('active'));
}

cancelWatched && cancelWatched.addEventListener('click', () => watchedModal.classList.remove('active'));

confirmWatched && confirmWatched.addEventListener('click', () => {
    const ratingEl = document.querySelector('input[name="modal_rating"]:checked');
    const rating = ratingEl ? ratingEl.value : 0;

    fetch('/cinetex/mark_watched.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `movie_id=${movieId}&rating=${rating}`
    })
    .then(r => r.json())
    .then(d => {
        showToast(d.message, d.success ? 'success' : 'error');
        watchedModal.classList.remove('active');
        if (d.success) {
            btnWatched.textContent = '✔ Already Watched';
            btnWatched.classList.replace('btn-primary', 'btn-outline');
            btnWatched.disabled = true;
            const wlBtn = document.getElementById('btnWatchlist');
            if (wlBtn) wlBtn.style.display = 'none';
        }
    });
});

// Add to Watchlist
const btnWatchlist = document.getElementById('btnWatchlist');
if (btnWatchlist) {
    btnWatchlist.addEventListener('click', () => {
        fetch('/cinetex/add_watchlist.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `movie_id=${movieId}`
        })
        .then(r => r.json())
        .then(d => {
            showToast(d.message, d.success ? 'success' : 'info');
            if (d.success) {
                btnWatchlist.textContent = '✖ Remove from Watchlist';
                btnWatchlist.id = 'btnRemoveWatchlist';
                attachRemove();
            }
        });
    });
}

// Remove from Watchlist
function attachRemove() {
    const rmBtn = document.getElementById('btnRemoveWatchlist');
    if (rmBtn) {
        rmBtn.addEventListener('click', () => {
            fetch('/cinetex/remove_watchlist.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `movie_id=${movieId}`
            })
            .then(r => r.json())
            .then(d => {
                showToast(d.message, d.success ? 'success' : 'error');
                if (d.success) location.reload();
            });
        });
    }
}
attachRemove();

// Rating form
document.getElementById('ratingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const ratingEl = document.querySelector('#starInput input[name="rating"]:checked');
    if (!ratingEl) { showToast('Please select a star rating.', 'error'); return; }
    const rating = ratingEl.value;

    fetch('/cinetex/rate_movie.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `movie_id=${movieId}&rating=${rating}`
    })
    .then(r => r.json())
    .then(d => showToast(d.message, d.success ? 'success' : 'error'));
});

// Close modal on overlay click
watchedModal.addEventListener('click', e => {
    if (e.target === watchedModal) watchedModal.classList.remove('active');
});
</script>

<?php include 'includes/footer.php'; ?>
