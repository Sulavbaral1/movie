<?php
$page_title = 'Add Movie';
include __DIR__ . '/includes/header.php';

$genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Thriller'];
$success = '';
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
    } elseif (!in_array($genre, $genres)) {
        $error = 'Invalid genre selected.';
    } elseif ($rating < 0 || $rating > 10) {
        $error = 'Rating must be between 0 and 10.';
    } else {
        // Handle poster upload
        $poster_filename = 'default_poster.jpg';
        if (!empty($_FILES['poster']['name'])) {
            $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $ftype = $_FILES['poster']['type'];
            if (!in_array($ftype, $allowed)) {
                $error = 'Poster must be JPG, PNG, or WebP image.';
            } elseif ($_FILES['poster']['size'] > 5 * 1024 * 1024) {
                $error = 'Poster must be under 5MB.';
            } else {
                $ext = pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION);
                $poster_filename = 'poster_' . time() . '_' . mt_rand(1000, 9999) . '.' . strtolower($ext);
                $upload_path = __DIR__ . '/../uploads/posters/' . $poster_filename;
                if (!move_uploaded_file($_FILES['poster']['tmp_name'], $upload_path)) {
                    $error = 'Failed to upload poster. Check folder permissions.';
                    $poster_filename = 'default_poster.jpg';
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

            $sql = "INSERT INTO movies (title, genre, description, release_year, rating, director, duration_min, cast_members, poster)
                    VALUES ('$t_esc','$g_esc','$d_esc',$release_year,$rating,'$di_esc',$duration,'$c_esc','$p_esc')";

            if (mysqli_query($conn, $sql)) {
                $new_id = mysqli_insert_id($conn);
                header("Location: /cinetex/admin/edit_movie.php?id=$new_id&success=Movie+added+successfully");
                exit();
            } else {
                $error = 'Database error: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<?php if ($error): ?>
    <div class="admin-alert error">❌
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="admin-form-card">
        <div class="admin-section-header" style="margin-bottom:24px;">
            <h2>➕ Add New Movie</h2>
            <a href="/cinetex/admin/movies.php" class="btn btn-outline btn-sm">← Back to Movies</a>
        </div>

        <div class="form-grid">
            <!-- Title -->
            <div class="form-group full">
                <label>Movie Title *</label>
                <input type="text" name="title" placeholder="e.g. Inception" required
                    value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
            </div>

            <!-- Genre -->
            <div class="form-group">
                <label>Genre *</label>
                <select name="genre" required>
                    <option value="">Select genre…</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?php echo $g; ?>" <?php if (($_POST['genre'] ?? '') === $g)
                               echo 'selected'; ?>>
                            <?php echo $g; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Release Year -->
            <div class="form-group">
                <label>Release Year *</label>
                <input type="number" name="release_year" min="1900" max="2030" placeholder="2024" required
                    value="<?php echo htmlspecialchars($_POST['release_year'] ?? ''); ?>">
            </div>

            <!-- Rating -->
            <div class="form-group">
                <label>Rating (0–10)</label>
                <input type="number" name="rating" min="0" max="10" step="0.1" placeholder="8.5"
                    value="<?php echo htmlspecialchars($_POST['rating'] ?? '0'); ?>">
            </div>

            <!-- Duration -->
            <div class="form-group">
                <label>Duration (minutes) *</label>
                <input type="number" name="duration_min" min="1" placeholder="120" required
                    value="<?php echo htmlspecialchars($_POST['duration_min'] ?? ''); ?>">
            </div>

            <!-- Director -->
            <div class="form-group full">
                <label>Director *</label>
                <input type="text" name="director" placeholder="e.g. Christopher Nolan" required
                    value="<?php echo htmlspecialchars($_POST['director'] ?? ''); ?>">
            </div>

            <!-- Cast -->
            <div class="form-group full">
                <label>Cast Members</label>
                <input type="text" name="cast_members" placeholder="e.g. Leonardo DiCaprio, Tom Hardy, Ellen Page"
                    value="<?php echo htmlspecialchars($_POST['cast_members'] ?? ''); ?>">
            </div>

            <!-- Description -->
            <div class="form-group full">
                <label>Description *</label>
                <textarea name="description" rows="5" placeholder="Enter movie description…"
                    required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>

            <!-- Poster Upload -->
            <div class="form-group full">
                <label>Poster Image (JPG/PNG/WebP, max 5MB)</label>
                <div style="display:flex;align-items:flex-start;gap:20px;">
                    <div class="poster-preview" id="posterPreview">🎬</div>
                    <div style="flex:1;">
                        <input type="file" name="poster" accept="image/jpeg,image/png,image/webp" id="posterInput">
                        <p style="font-size:12px;color:var(--text-muted);margin-top:8px;">
                            Upload a movie poster. Leave empty to use the default placeholder.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <div style="display:flex;gap:12px;justify-content:flex-end;">
            <a href="/cinetex/admin/movies.php" class="btn btn-outline">Cancel</a>
            <button type="submit" class="btn btn-primary">✅ Add Movie</button>
        </div>
    </div>
</form>

<script>
    // Poster preview
    document.getElementById('posterInput').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                const prev = document.getElementById('posterPreview');
                prev.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>