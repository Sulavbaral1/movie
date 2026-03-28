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

// Check already in watchlist
$check = mysqli_query(
    $conn,
    "SELECT id FROM watchlist WHERE user_id=$user_id AND movie_id=$movie_id LIMIT 1"
);

if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Already in your watchlist']);
    exit();
}

// Check already watched
$watched_check = mysqli_query(
    $conn,
    "SELECT id FROM watched WHERE user_id=$user_id AND movie_id=$movie_id LIMIT 1"
);

if (mysqli_num_rows($watched_check) > 0) {
    echo json_encode(['success' => false, 'message' => 'You have already watched this movie']);
    exit();
}

$insert = mysqli_query(
    $conn,
    "INSERT INTO watchlist (user_id, movie_id) VALUES ($user_id, $movie_id)"
);

if ($insert) {
    echo json_encode(['success' => true, 'message' => 'Added to your watchlist! 📋']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add to watchlist']);
}
?>