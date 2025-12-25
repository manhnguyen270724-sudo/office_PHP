<?php
session_start();
require_once(__DIR__ . '/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Nhận dữ liệu từ form
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $office_type_id = $_POST['office_type_id'];
    $district = $_POST['district'];
    $price_month = $_POST['price_month'];
    $area = $_POST['area'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // 2. Xử lý upload ảnh (nếu có)
    $imageName = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        
        // Đặt tên file mới để tránh trùng
        $imageName = time() . '_' . $fileName;
        
        // Đường dẫn lưu ảnh
        $uploadPath = __DIR__ . '/../assets/images/office/' . $imageName;
        
        move_uploaded_file($tmpName, $uploadPath);
    }

    // 3. Update vào Database
    try {
        if ($imageName) {
            // Nếu có ảnh mới
            $sql = "UPDATE offices SET name = :name, office_type_id = :type, district = :dist, price_month = :price, 
                    area = :area, address = :addr, description = :desc, image = :img, status = :status WHERE id = :id";
            $params = [
                ':name' => $name,
                ':type' => $office_type_id,
                ':dist' => $district,
                ':price' => $price_month,
                ':area' => $area,
                ':addr' => $address,
                ':desc' => $description,
                ':img' => $imageName,
                ':status' => $status,
                ':id' => $id
            ];
        } else {
            // Không có ảnh mới
            $sql = "UPDATE offices SET name = :name, office_type_id = :type, district = :dist, price_month = :price, 
                    area = :area, address = :addr, description = :desc, status = :status WHERE id = :id";
            $params = [
                ':name' => $name,
                ':type' => $office_type_id,
                ':dist' => $district,
                ':price' => $price_month,
                ':area' => $area,
                ':addr' => $address,
                ':desc' => $description,
                ':status' => $status,
                ':id' => $id
            ];
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        // Thành công -> Quay về trang danh sách
        header("Location: office-list.php");
        exit;

    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }
}
?>
