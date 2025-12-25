<?php
// admin/blog-delete.php
require_once(__DIR__ . '/../config/database.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // (Tùy chọn) Lấy tên ảnh để xóa file ảnh khỏi thư mục cho nhẹ host
    // $stmt = $conn->prepare("SELECT image FROM blogs WHERE id = :id");
    // $stmt->execute(['id'=>$id]);
    // $row = $stmt->fetch();
    // if($row && $row['image']) { unlink(__DIR__ . '/../assets/images/blogs/' . $row['image']); }

    // Xóa trong Database
    $stmt = $conn->prepare("DELETE FROM blogs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    header("Location: blog-list.php");
    exit;
}
?>
