<?php
$page_title = 'My Watchlist';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$wl_res = mysqli_query(
    $conn,
    "SELECT w.id as wl_id, w.added_at, m.*
     FROM watchlist w
     JOIN movies m ON w.movie_id = m.id
     WHERE w.user_id = $user_id
     ORDER BY w.added_at DESC"
);

$watchlist_items = [];
while ($row = mysqli_fetch_assoc($wl_res))
    $watchlist_items[] = $row;
?>

<div class="page-header">
    <h1>📋 My Watchlist</h1>
    <p>
        <?php echo count($watchlist_items); ?> movie
        <?php echo count($watchlist_items) !== 1 ? 's' : ''; ?> saved
    </p>
</div>

<section class="section">
    <?php if (empty($watchlist_items)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>Your watchlist is empty</h3>
            <p>Add movies from the homepage or movie pages to save them here.</p>
            <a href="index.php" class="btn btn-primary">Browse Movies</a>
        </div>
    <?php else: ?>
        <div class="watchlist-grid">
            <?php foreach ($watchlist_items as $item): ?>
                <div class="watchlist-card" id="wl-card-<?php echo $item['id']; ?>">
                    <div class="watchlist-card-poster"
                        style="background:linear-gradient(135deg,#1a1a26,#2a2a36);display:flex;align-items:center;justify-content:center;font-size:28px;">
                        🎬</div>

                    <div class="watchlist-card-info">
                        <div class="watchlist-card-title">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </div>
                        <div class="watchlist-card-genre">
                            <?php echo htmlspecialchars($item['genre']); ?>
                        </div>
                        <div class="watchlist-card-meta">
                            ⭐
                            <?php echo $item['rating']; ?> &nbsp;•&nbsp;
                            <?php echo $item['release_year']; ?> &nbsp;•&nbsp;
                            ⏱
                            <?php echo $item['duration_min']; ?> min
                            <br>
                            <span style="font-size:11px;">Added
                                <?php echo date('M j, Y', strtotime($item['added_at'])); ?>
                            </span>
                        </div>
                        <div class="watchlist-card-actions">
                            <a href="movie.php?id=<?php echo $item['id']; ?>" class="btn btn-secondary btn-sm">👁 View</a>
                            <button class="btn btn-primary btn-sm btn-mark-watched" data-movie-id="<?php echo $item['id']; ?>"
                                data-wl-id="<?php echo $item['wl_id']; ?>">✔ Watched</button>
                            <button class="btn btn-danger btn-sm btn-remove-wl" data-movie-id="<?php echo $item['id']; ?>"
                                data-wl-id="<?php echo $item['wl_id']; ?>">✖ Remove</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Mark Watched Modal -->
<div class="modal-overlay" id="mwModal">
    <div class="modal-box">
        <div style="font-size:48px;margin-bottom:12px;">🎬</div>
        <h3>Mark as Watched</h3>
        <p>Give this movie a quick rating!</p>
        <div class="star-input" id="mwStars" style="justify-content:center;font-size:36px;">
            <input type="radio" id="mws5" name="mw_rating" value="5"><label for="mws5">★</label>
            <input type="radio" id="mws4" name="mw_rating" value="4"><label for="mws4">★</label>
            <input type="radio" id="mws3" name="mw_rating" value="3"><label for="mws3">★</label>
            <input type="radio" id="mws2" name="mw_rating" value="2"><label for="mws2">★</label>
            <input type="radio" id="mws1" name="mw_rating" value="1"><label for="mws1">★</label>
        </div>
        <div class="modal-actions">
            <button class="btn btn-primary" id="confirmMW">✔ Confirm</button>
            <button class="btn btn-outline" id="cancelMW">Cancel</button>
        </div>
    </div>
</div>

<script>
    let pendingMovieId = null;
    let pendingWlId = null;
    const mwModal = document.getElementById('mwModal');

    document.querySelectorAll('.btn-mark-watched').forEach(btn => {
        btn.addEventListener('click', function () {
            pendingMovieId = this.dataset.movieId;
            pendingWlId = this.dataset.wlId;
            mwModal.classList.add('active');
        });
    });

    document.getElementById('cancelMW').addEventListener('click', () => mwModal.classList.remove('active'));

    document.getElementById('confirmMW').addEventListener('click', () => {
        const rEl = document.querySelector('#mwStars input[name="mw_rating"]:checked');
        const rating = rEl ? rEl.value : 0;

        fetch('/cinetex/mark_watched.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `movie_id=${pendingMovieId}&rating=${rating}`
        })
            .then(r => r.json())
            .then(d => {
                mwModal.classList.remove('active');
                showToast(d.message, d.success ? 'success' : 'error');
                if (d.success) {
                    const card = document.getElementById(`wl-card-${pendingWlId}`);
                    if (card) card.remove();
                    // update count
                    const p = document.querySelector('.page-header p');
                    if (p) { const n = document.querySelectorAll('.watchlist-card').length; p.textContent = `${n} movie${n !== 1 ? 's' : ''} saved`; }
                }
            });
    });

    document.querySelectorAll('.btn-remove-wl').forEach(btn => {
        btn.addEventListener('click', function () {
            const movieId = this.dataset.movieId;
            const wlId = this.dataset.wlId;
            fetch('/cinetex/remove_watchlist.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `movie_id=${movieId}`
            })
                .then(r => r.json())
                .then(d => {
                    showToast(d.message, d.success ? 'success' : 'error');
                    if (d.success) {
                        const card = document.getElementById(`wl-card-${wlId}`);
                        if (card) card.remove();
                        const n = document.querySelectorAll('.watchlist-card').length;
                        const p = document.querySelector('.page-header p');
                        if (p) p.textContent = `${n} movie${n !== 1 ? 's' : ''} saved`;
                        if (n === 0) location.reload();
                    }
                });
        });
    });

    mwModal.addEventListener('click', e => { if (e.target === mwModal) mwModal.classList.remove('active'); });
</script>

<?php include 'includes/footer.php'; ?>