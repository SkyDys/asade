<?php
// File: delete_comment.php
include 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comment_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    // Validasi
    if (!$comment_id) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID Komentar tidak valid."]);
        $conn->close();
        exit();
    }

    // Prepared Statement untuk DELETE
    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->bind_param("i", $comment_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Komentar berhasil dihapus."]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Gagal menghapus: " . $conn->error]);
    }

    $stmt->close();
}
$conn->close();
?>