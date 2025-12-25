<?php
// booking-process.php
session_start();
require_once("config/database.php");

// Chỉ xử lý khi có POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Lọc dữ liệu đầu vào (Sanitize)
    $office_id = isset($_POST['office_id']) ? intval($_POST['office_id']) : 0;
    $name      = isset($_POST['customer_name']) ? trim(strip_tags($_POST['customer_name'])) : '';
    $phone     = isset($_POST['customer_phone']) ? trim(strip_tags($_POST['customer_phone'])) : '';
    $email     = isset($_POST['customer_email']) ? trim(strip_tags($_POST['customer_email'])) : '';
    $note      = isset($_POST['note']) ? trim(strip_tags($_POST['note'])) : '';

    // 2. Validate phía Server (Bảo mật lớp 2)
    $errors = [];
    if ($office_id <= 0) $errors[] = "Văn phòng không hợp lệ.";
    if (empty($name)) $errors[] = "Họ tên không được để trống.";
    if (empty($phone)) $errors[] = "Số điện thoại không được để trống.";

    // Nếu có lỗi, quay lại trang trước và báo lỗi (bạn có thể cải tiến để hiển thị đẹp hơn)
    if (!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "'); window.history.back();</script>";
        exit;
    }

    // 3. Xử lý lưu Database
    try {
        $sql = "INSERT INTO booking_requests (office_id, customer_name, customer_phone, customer_email, note, status, created_at) 
                VALUES (:oid, :name, :phone, :email, :note, 'pending', NOW())";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':oid' => $office_id,
            ':name' => $name,
            ':phone' => $phone,
            ':email' => $email,
            ':note' => $note
        ]);

        // 4. Chuyển hướng thành công
        header("Location: booking-success.php");
        exit;

    } catch (PDOException $e) {
        // Ghi log lỗi (thay vì hiện ra màn hình user)
        error_log("Booking Error: " . $e->getMessage());
        die("Hệ thống đang bận, vui lòng thử lại sau.");
    }

} else {
    // Nếu truy cập trực tiếp file này -> Về trang chủ
    header("Location: index.php");
    exit;
}
?>