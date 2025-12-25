<?php
session_start();
// Sử dụng __DIR__ để định vị chính xác file kết nối
require_once(__DIR__ . "/config/database.php");

// 1. Lấy văn phòng nổi bật (is_featured = 1)
$sqlHot = "SELECT o.*, t.name as type_name 
           FROM offices o 
           JOIN office_types t ON o.office_type_id = t.id 
           WHERE o.status = 'available' AND o.is_featured = 1 
           LIMIT 4";
$hotOffices = $conn->query($sqlHot)->fetchAll();

// 2. Lấy văn phòng mới nhất
$sqlNew = "SELECT o.*, t.name as type_name 
           FROM offices o 
           JOIN office_types t ON o.office_type_id = t.id 
           WHERE o.status = 'available' 
           ORDER BY o.created_at DESC LIMIT 8";
$newOffices = $conn->query($sqlNew)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Office Rental</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include("includes/header.php"); ?>
    
    <?php include("includes/banner.php"); ?>

    <div class="container" style="margin-top: 40px;">
        <h3 class="section-title">Văn phòng Nổi Bật</h3>
        <div class="row">
            <?php foreach ($hotOffices as $item): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="office-card">
                        <div class="office-img-wrapper">
                            <a href="detail.php?id=<?= $item['id'] ?>">
                                <img src="assets/images/office/<?= $item['image'] ?>" class="office-img" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                            </a>
                            <span class="label-type"><?= $item['type_name'] ?></span>
                        </div>
                        <div class="office-body">
                            <h4 class="office-title">
                                <a href="detail.php?id=<?= $item['id'] ?>"><?= $item['name'] ?></a>
                            </h4>
                            <p class="text-muted"><i class="fa fa-map-marker"></i> Q.<?= $item['district'] ?></p>
                            <div class="row">
                                <div class="col-xs-6">
                                    <i class="fa fa-users"></i> <?= $item['capacity'] ?> chỗ
                                </div>
                                <div class="col-xs-6 text-right office-price">
                                    <?= number_format($item['price_month']/1000000, 1) ?> tr/th
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <h3 class="section-title" style="margin-top: 40px;">Văn phòng Mới Nhất</h3>
        <div class="row">
            <?php foreach ($newOffices as $item): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="office-card">
                        <div class="office-img-wrapper">
                            <a href="detail.php?id=<?= $item['id'] ?>">
                                <img src="assets/images/office/<?= $item['image'] ?>" class="office-img" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                            </a>
                        </div>
                        <div class="office-body">
                            <h4 class="office-title">
                                <a href="detail.php?id=<?= $item['id'] ?>"><?= $item['name'] ?></a>
                            </h4>
                            <p class="office-price"><?= number_format($item['price_month']) ?> đ/tháng</p>
                            <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-default btn-block btn-sm">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>