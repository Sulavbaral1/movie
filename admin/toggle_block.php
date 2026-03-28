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

// Get current status
$res = mysqli_query($conn, "SELECT is_blocked FROM users WHERE id=$user_id LIMIT 1");
if (!$res || mysqli_num_rows($res) === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}

$current = (int) mysqli_fetch_assoc($res)['is_blocked'];
$new_status = $current ? 0 : 1;

mysqli_query($conn, "UPDATE users SET is_blocked=$new_status WHERE id=$user_id");

echo json_encode([
    'success' => true,
    'blocked' => (bool) $new_status
]);
?>