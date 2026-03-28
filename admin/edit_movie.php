<?php
$genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Thriller'];
include __DIR__ . '/includes/header.php';

$movie_id = (int) ($_GET['id'] ?? 0);
if ($movie_id <= 0) {
    header("Location: /cinetex/admin/movies.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM movies WHERE id=$movie_id LIMIT 1");
if (!$res || mysqli_num_rows($res) === 0) {
    header("Location: /cinetex/admin/movies.php?error=Movie+not+found");
    exit();
}
$movie = mysqli_fetch_assoc($res);

$page_title = 'Edit: ' . htmlspecialchars($movie['title']);

$success = $_GET['success'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $release_year = (int) ($_POST['release_year'] ?? 0);
    $rating = (float) ($_POST['rating'] ?? 0);
    $director = trim($_POST['director'] ?? '');
    $duration = (int) ($_POST['duration_min'] ?? 0);
    $cast = trim($_POST['cast_members'] ?? '');

    if (!$title || !$genre || !$description || !$release_year || !$director || !$duration) {
        $error = 'Please fill in all required fields.';
    } else {
        // Handle poster upload
        $poster_filename = $movie['poster'];
        if (!empty($_FILES['poster']['name'])) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $ftype = $_FILES['poster']['type'];
            if (!in_array($ftype, $allowed)) {
                $error = 'Poster must be JPG, PNG, or WebP.';
            } elseif ($_FILES['poster']['size'] > 5 * 1024 * 1024) {
                $error = 'Poster must be under 5MB.';
            } else {
                $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
                $new_poster = 'poster_' . time() . '_' . mt_rand(1000, 9999) . '.' . strtolower($ext);
                $upload_path = __DIR__ . '/../uploads/posters/' . $new_poster;
                if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_path)) {
                    // Delete old poster if not default
                    if ($movie['poster'] && $movie['poster'] !== 'default_poster.jpg') {
                        $old = __DIR__ . '/../uploads/posters/' . $movie['poster'];
                        if (file_exists($old))
                            @unlink($old);
                    }
                    $poster_filename = $new_poster;
                } else {
                    $error = 'Failed to upload poster.';
                }
            }
        }

        if (!$error) {
            $t_esc = mysqli_real_escape_string($conn, $title);
            $g_esc = mysqli_real_escape_string($conn, $genre);
            $d_esc = mysqli_real_escape_string($conn, $description);
            $di_esc = mysqli_real_escape_string($conn, $director);
            $c_esc = mysqli_real_escape_string($conn, $cast);
            $p_esc = mysqli_real_escape_string($conn, $poster_filename);

            $sql = "UPDATE movies SET
                        title='$t_esc', genre='$g_esc', description='$d_esc',
                        release_year=$release_year, rating=$rating, director='$di_esc',
                        duration_min=$duration, cast_members='$c_esc', poster='$p_esc'
                    WHERE id=$movie_id";

            if (mysqli_query($conn, $sql)) {
                // Refresh movie data
                $movie = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM movies WHERE id=$movie_id LIMIT 1"));
                $success = 'Movie updated successfully!';
            } else {
                $error = 'DB error: ' . mysqli_error($conn);
            }
        }
    }
}

// Use POST values if error, else DB values
$vals = ($_SERVER['REQUEST_METHOD'] === 'POST' && $error) ? $_POST : $movie;
?>

<?php if ($success): ?>
    <div class="admin-alert success">✅
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="admin-alert error">❌
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="admin-form-card">
        <div class="admin-section-header" style="margin-bottom:24px;">
            <h2>✏️ Edit Movie</h2>
            <div style="display:flex;gap:8px;">
                <a href="/cinetex/movie.php?id=<?php echo $movie_id; ?>" target="_blank"
                    class="btn btn-outline btn-sm">👁️ View</a>
                <a href="/cinetex/admin/movies.php" class="btn btn-outline btn-sm">← Back</a>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group full">
                <label>Movie Title *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($vals['title'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Genre *</label>
                <select name="genre" required>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?php echo $g; ?>" <?php if (($vals['genre'] ?? '') === $g)
                               echo 'selected'; ?>>
                            <?php echo $g; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Release Year *</label>
                <input type="number" name="release_year" min="1900" max="2030" required
                    value="<?php echo htmlspecialchars($vals['release_year'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Rating (0–10)</label>
                <input type="number" name="rating" min="0" max="10" step="0.1"
                    value="<?php echo htmlspecialchars($vals['rating'] ?? '0'); ?>">
            </div>
            <div class="form-group">
                <label>Duration (minutes) *</label>
                <input type="number" name="duration_min" min="1" required
                    value="<?php echo htmlspecialchars($vals['duration_min'] ?? ''); ?>">
            </div>
            <div class="form-group full">
                <label>Director *</label>
                <input type="text" name="director" required
                    value="<?php echo htmlspecialchars($vals['director'] ?? ''); ?>">
            </div>
            <div class="form-group full">
                <label>Cast Members</label>
                <input type="text" name="cast_members"
                    value="<?php echo htmlspecialchars($vals['cast_members'] ?? ''); ?>">
            </div>
            <div class="form-group full">
                <label>Description *</label>
                <textarea name="description" rows="5"
                    required><?php echo htmlspecialchars($vals['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group full">
                <label>Poster (leave empty to keep current)</label>
                <div style="display:flex;align-items:flex-start;gap:20px;">
                    <div class="poster-preview" id="posterPreview">
                        <?php
                        $poster_path = '/cinetex/uploads/posters/' . ($movie['poster'] ?? '');
                        $full_path = __DIR__ . '/../uploads/posters/' . ($movie['poster'] ?? '');
                        if ($movie['poster'] && $movie['poster'] !== 'default_poster.jpg' && file_exists($full_path)):
                            ?>
                            <img src="<?php echo $poster_path; ?>"
                                style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
                        <?php else: ?>🎬
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;">
                        <input type="file" name="poster" accept="image/jpeg,image/png,image/webp" id="posterInput">
                        <p style="font-size:12px;color:var(--text-muted);margin-top:8px;">
                            Current: <code
                                style="color:var(--admin-gold);"><?php echo htmlspecialchars($movie['poster']); ?></code>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider"></div>
        <div style="display:flex;gap:12px;justify-content:flex-end;">
            <a href="/cinetex/admin/movies.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
        </div>
    </div>
</form>

<script>
    document.getElementById('posterInput').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('posterPreview').innerHTML =
                    `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>