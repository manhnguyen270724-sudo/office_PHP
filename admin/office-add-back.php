<?php
session_start();
require_once(__DIR__ . '/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Nhận dữ liệu từ form
    $name = $_POST['name'];
    $office_type_id = $_POST['office_type_id'];
    $district = $_POST['district'];
    $price_month = $_POST['price_month'];
    $area = $_POST['area'];
    $address = $_POST['address'];
    $description = $_POST['description'];

    // 2. Xử lý upload ảnh
    $imageName = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        
        // Đặt tên file mới để tránh trùng: time_tenfilegoc.jpg
        $imageName = time() . '_' . $fileName;
        
        // Đường dẫn lưu ảnh (lưu ý: từ admin phải lùi ra ../ rồi vào assets)
        $uploadPath = __DIR__ . '/../assets/images/office/' . $imageName;
        
        move_uploaded_file($tmpName, $uploadPath);
    }

    // 3. Insert vào Database
    try {
        $sql = "INSERT INTO offices (name, office_type_id, district, price_month, area, address, description, image, status) 
                VALUES (:name, :type, :dist, :price, :area, :addr, :desc, :img, 'available')";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':type' => $office_type_id,
            ':dist' => $district,
            ':price' => $price_month,
            ':area' => $area,
            ':addr' => $address,
            ':desc' => $description,
            ':img' => $imageName
        ]);

        // Thành công -> Quay về trang danh sách
        header("Location: office-list.php");
        exit;

    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }
}
?>
