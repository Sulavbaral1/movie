<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if (strlen($q) < 2) {
    echo json_encode([]);
    exit();
}

$q_esc = mysqli_real_escape_string($conn, $q);

// ── Primary search: title or genre LIKE match ─────────────────────────────
$res = mysqli_query(
    $conn,
    "SELECT id, title, genre, release_year, rating
     FROM movies
     WHERE title LIKE '%$q_esc%' OR genre LIKE '%$q_esc%'
     ORDER BY rating DESC LIMIT 5"
);

$movies = [];
while ($row = mysqli_fetch_assoc($res)) {
    $movies[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'genre' => $row['genre'],
        'release_year' => $row['release_year'],
        'rating' => $row['rating'],
        'fallback' => false
    ];
}

// ── Fallback: nothing matched → return 3 top-rated suggestions ────────────
if (empty($movies)) {
    // Try to detect genre keywords in the query for smarter fallback
    $genres = ['Action', 'Comedy', 'Drama', 'Sci-Fi', 'Horror', 'Romance', 'Thriller'];
    $matched_genre = null;
    foreach ($genres as $g) {
        if (stripos($q, $g) !== false) {
            $matched_genre = $g;
            break;
        }
    }

    if ($matched_genre) {
        $g_esc = mysqli_real_escape_string($conn, $matched_genre);
        $fallback_res = mysqli_query(
            $conn,
            "SELECT id, title, genre, release_year, rating
             FROM movies WHERE genre='$g_esc'
             ORDER BY rating DESC LIMIT 3"
        );
    } else {
        // Return highest-rated movies overall as suggestions
        $fallback_res = mysqli_query(
            $conn,
            "SELECT id, title, genre, release_year, rating
             FROM movies ORDER BY rating DESC LIMIT 3"
        );
    }

    while ($row = mysqli_fetch_assoc($fallback_res)) {
        $movies[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'genre' => $row['genre'],
            'release_year' => $row['release_year'],
            'rating' => $row['rating'],
            'fallback' => true,
            'fallback_label' => 'You might like'
        ];
    }
}

echo json_encode($movies);
?>