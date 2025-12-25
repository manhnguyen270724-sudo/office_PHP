<?php
session_start();
require_once("config/database.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Lấy thông tin chi tiết
$stmt = $conn->prepare("SELECT o.*, t.name as type_name 
                        FROM offices o 
                        JOIN office_types t ON o.office_type_id = t.id 
                        WHERE o.id = :id");
$stmt->execute(['id' => $id]);
$office = $stmt->fetch();

if (!$office) {
    die("Văn phòng không tồn tại hoặc đã bị xóa.");
}
?>
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $office['name'] ?></title>
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    </head>
<body>

<?php include("includes/header.php"); ?>

<div class="container">
    <div class="row">
        <div class="col-md-7">
            <img src="assets/images/office/<?= $office['image'] ?>" class="img-responsive img-thumbnail" style="width: 100%;">
            <div style="margin-top: 30px;">
                <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px;">Mô tả chi tiết</h3>
                <div class="office-description">
                    <?= nl2br($office['description']) ?>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <h1 class="office-detail-title"><?= $office['name'] ?></h1>
            <p class="text-muted"><i class="fa fa-map-marker"></i> <?= $office['address'] ?>, Quận <?= $office['district'] ?></p>
            
            <div class="detail-price-box">
                Giá: <?= number_format($office['price_month']) ?> VNĐ/tháng
            </div>

            <div class="panel panel-primary booking-form-panel">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-calendar-check-o"></i> ĐĂNG KÝ XEM VĂN PHÒNG</h3>
                </div>
                <div class="panel-body">
                    <form action="booking-process.php" method="POST" id="bookingForm">
                        <input type="hidden" name="office_id" value="<?= $office['id'] ?>">
                        
                        <div class="form-group">
                            <label>Họ và tên:</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Nhập họ tên..." required
                                   value="<?= isset($_SESSION['user_name_login']) ? $_SESSION['user_name_login'] : '' ?>">
                        </div>

                        <div class="form-group">
                            <label>Số điện thoại:</label>
                            <input type="text" name="customer_phone" class="form-control" placeholder="Nhập SĐT..." required>
                        </div>

                        <div class="form-group">
                            <label>Email:</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="Nhập email..." required>
                        </div>

                        <div class="form-group">
                            <label>Ghi chú:</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger btn-block btn-lg">GỬI YÊU CẦU</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>