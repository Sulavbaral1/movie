<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['movie_id']) || empty($_POST['rating'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$movie_id = (int) $_POST['movie_id'];
$rating = (int) $_POST['rating'];

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 5']);
    exit();
}

$query = "INSERT INTO ratings (user_id, movie_id, rating)
          VALUES ($user_id, $movie_id, $rating)
          ON DUPLICATE KEY UPDATE rating=$rating, rated_at=NOW()";

if (mysqli_query($conn, $query)) {
    echo json_encode(['success' => true, 'message' => "Rating saved: {$rating}/5 ⭐"]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save rating']);
}
?>