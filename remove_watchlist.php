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

$delete = mysqli_query(
    $conn,
    "DELETE FROM watchlist WHERE user_id=$user_id AND movie_id=$movie_id"
);

if ($delete && mysqli_affected_rows($conn) > 0) {
    echo json_encode(['success' => true, 'message' => 'Removed from watchlist']);
} else {
    echo json_encode(['success' => false, 'message' => 'Movie was not in your watchlist']);
}
?>