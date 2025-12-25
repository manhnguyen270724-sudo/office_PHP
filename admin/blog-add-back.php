<?php
// admin/blog-add-back.php
session_start();
require_once(__DIR__ . '/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    // Xử lý Upload Ảnh
    $imageName = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Tạo tên file ngẫu nhiên để không trùng
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'blog_' . time() . '.' . $ext;
        
        // Đường dẫn lưu: lùi ra admin -> vào assets -> images -> blogs
        $targetDir = __DIR__ . '/../assets/images/blogs/';
        
        // Kiểm tra xem thư mục có tồn tại chưa, nếu chưa thì tạo
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    // Insert vào Database
    try {
        $sql = "INSERT INTO blogs (title, content, image, created_at) VALUES (:title, :content, :image, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':image' => $imageName
        ]);

        // Thành công -> Về trang danh sách
        header("Location: blog-list.php");
        exit;
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }
}
?>
