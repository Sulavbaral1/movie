<?php
session_start();
include __DIR__ . '/../../db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

$movie_id = (int) ($_POST['movie_id'] ?? 0);
if ($movie_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid movie ID']);
    exit();
}

// Fetch poster filename to delete the file
$poster_res = mysqli_query($conn, "SELECT poster FROM movies WHERE id=$movie_id LIMIT 1");
if ($poster_res && mysqli_num_rows($poster_res)) {
    $poster = mysqli_fetch_assoc($poster_res)['poster'];
    if ($poster && $poster !== 'default_poster.jpg') {
        $poster_path = __DIR__ . '/../../uploads/posters/' . $poster;
        if (file_exists($poster_path))
            @unlink($poster_path);
    }
}

// Delete related records first (watchlist, watched, ratings), then movie
mysqli_query($conn, "DELETE FROM watchlist WHERE movie_id=$movie_id");
mysqli_query($conn, "DELETE FROM watched WHERE movie_id=$movie_id");
mysqli_query($conn, "DELETE FROM ratings WHERE movie_id=$movie_id");
$deleted = mysqli_query($conn, "DELETE FROM movies WHERE id=$movie_id");

if ($deleted && mysqli_affected_rows($conn) > 0) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Movie not found or DB error: ' . mysqli_error($conn)]);
}
?>