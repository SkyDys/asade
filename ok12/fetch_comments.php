<?php
// File: fetch_comments.php
include 'db_config.php';

// Ambil semua komentar, urutkan berdasarkan yang terbaru
$sql = "SELECT id, name, comment_text, created_at FROM comments ORDER BY created_at DESC";
$result = $conn->query($sql);

$comments = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $comments[] = [
            "id" => $row['id'],
            "name" => htmlspecialchars($row['name']), 
            "text" => htmlspecialchars($row['comment_text']),
            "timestamp" => $row['created_at']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($comments);

$conn->close();
?>