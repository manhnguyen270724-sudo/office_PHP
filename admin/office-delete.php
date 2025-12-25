<?php
require_once(__DIR__ . '/../config/database.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Xóa văn phòng theo ID
    $stmt = $conn->prepare("DELETE FROM offices WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    // Quay về danh sách
    header("Location: office-list.php");
    exit;
}
?>
