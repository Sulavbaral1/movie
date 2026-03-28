<?php
session_start();
include __DIR__ . '/../../db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = (int) ($_POST['user_id'] ?? 0);
if ($user_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit();
}

// Cascade delete all user data
mysqli_query($conn, "DELETE FROM ratings WHERE user_id=$user_id");
mysqli_query($conn, "DELETE FROM watchlist WHERE user_id=$user_id");
mysqli_query($conn, "DELETE FROM watched WHERE user_id=$user_id");
$deleted = mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");

if ($deleted && mysqli_affected_rows($conn) > 0) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}
?>