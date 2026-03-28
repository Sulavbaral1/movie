<?php
$page_title = 'Manage Movies';
include __DIR__ . '/includes/header.php';

// Search/filter
$search = trim($_GET['search'] ?? '');
$filter_genre = $_GET['genre'] ?? '';

$where_parts = [];
if ($search) {
    $s_esc = mysqli_real_escape_string($conn, $search);
    $where_parts[] = "(title LIKE '%$s_esc%' OR director LIKE '%$s_esc%')";
}
if ($filter_genre) {
    $g_esc = mysqli_real_escape_string($conn, $filter_genre);
    $where_parts[] = "genre='$g_esc'";
}
$where = $where_parts ? 'WHERE ' . implode(' AND ', $where_parts) : '';

// Pagination
$per_page = 15;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

$total_count = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM movies $where"))['c'];
$total_pages = ceil($total_count / $per_page);

$movies_res = mysqli_query($conn, "SELECT * FROM movies $where ORDER BY id DESC LIMIT $per_page OFFSET $offset");

// Genre list for filter
$genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Thriller'];

// success/error flash messages
$success = $_GET['success'] ?? '';
$error_msg = $_GET['error'] ?? '';
?>

<?php if ($success): ?>
    <div class="admin-alert success">✅
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>
<?php if ($error_msg): ?>
    <div class="admin-alert error">❌
        <?php echo htmlspecialchars($error_msg); ?>
    </div>
<?php endif; ?>

<div class="admin-section-header">
    <h2>🎬 All Movies <span style="font-size:14px;color:var(--text-muted);font-weight:400;">(
            <?php echo $total_count; ?> total)
        </span></h2>
    <a href="/cinetex/admin/add_movie.php" class="btn btn-primary">➕ Add Movie</a>
</div>

<!-- Search & Filter -->
<div class="admin-search-bar" style="flex-wrap:wrap;">
    <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
        <input type="text" name="search" placeholder="🔍 Search by title or director…"
            value="<?php echo htmlspecialchars($search); ?>" style="flex:2;min-width:200px;">
        <select name="genre"
            style="padding:10px 14px;background:var(--admin-card);border:1px solid var(--admin-border);border-radius:var(--radius-sm);color:var(--text-primary);font-family:'Inter',sans-serif;outline:none;cursor:pointer;">
            <option value="">All Genres</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?php echo $g; ?>" <?php if ($filter_genre === $g)
                       echo 'selected'; ?>>
                    <?php echo $g; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary" type="submit">Filter</button>
        <?php if ($search || $filter_genre): ?>
            <a href="/cinetex/admin/movies.php" class="btn btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Movie</th>
                <th>Genre</th>
                <th>Year</th>
                <th>Rating</th>
                <th>Director</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($movies_res) === 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">
                        No movies found.
                    </td>
                </tr>
            <?php endif; ?>
            <?php while ($m = mysqli_fetch_assoc($movies_res)): ?>
                <tr id="movie-row-<?php echo $m['id']; ?>">
                    <td class="td-muted">
                        <?php echo $m['id']; ?>
                    </td>
                    <td>
                        <div style="font-weight:700;font-size:13px;max-width:260px;">
                            <?php echo htmlspecialchars($m['title']); ?>
                        </div>
                        <div
                            style="font-size:11px;color:var(--text-muted);margin-top:2px;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?php echo htmlspecialchars(substr($m['description'], 0, 80)); ?>…
                        </div>
                    </td>
                    <td><span class="badge badge-genre">
                            <?php echo htmlspecialchars($m['genre']); ?>
                        </span></td>
                    <td class="td-muted">
                        <?php echo $m['release_year']; ?>
                    </td>
                    <td><span style="color:var(--admin-gold);font-weight:700;">⭐
                            <?php echo $m['rating']; ?>
                        </span></td>
                    <td class="td-muted">
                        <?php echo htmlspecialchars($m['director']); ?>
                    </td>
                    <td style="text-align:center;white-space:nowrap;">
                        <a href="/cinetex/admin/edit_movie.php?id=<?php echo $m['id']; ?>" class="btn btn-blue btn-xs">✏️
                            Edit</a>
                        <button class="btn btn-danger btn-xs" style="margin-left:4px;"
                            onclick="deleteMovie(<?php echo $m['id']; ?>, '<?php echo addslashes($m['title']); ?>')">🗑️
                            Delete</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div class="pagination" style="margin-top:20px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <?php $params = http_build_query(array_merge($_GET, ['page' => $i])); ?>
            <?php if ($i === $page): ?>
                <span class="current">
                    <?php echo $i; ?>
                </span>
            <?php else: ?>
                <a href="/cinetex/admin/movies.php?<?php echo $params; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endif; ?>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<script>
    function deleteMovie(id, title) {
        if (!confirm(`Delete "${title}"?\n\nThis will also remove all watchlist, watched, and ratings data for this movie.`)) return;

        adminAjax('/cinetex/admin/delete_movie.php', { movie_id: id }, function (data) {
            if (data.success) {
                const row = document.getElementById('movie-row-' + id);
                if (row) { row.style.transition = 'opacity 0.3s'; row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
            } else {
                alert('Error: ' + (data.message || 'Could not delete movie'));
            }
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>