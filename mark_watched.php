<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['movie_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$movie_id = (int) $_POST['movie_id'];
$rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;

// Insert into watched (ignore if already present)
$watch_q = mysqli_query(
    $conn,
    "INSERT IGNORE INTO watched (user_id, movie_id) VALUES ($user_id, $movie_id)"
);

// Remove from watchlist if present
mysqli_query(
    $conn,
    "DELETE FROM watchlist WHERE user_id=$user_id AND movie_id=$movie_id"
);

// Save rating if provided
if ($rating >= 1 && $rating <= 5) {
    mysqli_query(
        $conn,
        "INSERT INTO ratings (user_id, movie_id, rating) VALUES ($user_id, $movie_id, $rating)
         ON DUPLICATE KEY UPDATE rating=$rating, rated_at=NOW()"
    );
}

if ($watch_q) {
    $msg = $rating > 0
        ? "Marked as watched & rated {$rating}/5 ⭐"
        : "Marked as watched! ✔";
    echo json_encode(['success' => true, 'message' => $msg]);
} else {
    echo json_encode(['success' => false, 'message' => 'Could not mark as watched']);
}
?>