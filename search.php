<?php
session_start();
require_once(__DIR__ . "/config/database.php");

$type_id = isset($_GET['type']) ? (int)$_GET['type'] : 0;
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "
    SELECT o.*, t.name AS type_name
    FROM offices o
    INNER JOIN office_types t ON o.office_type_id = t.id
    WHERE o.status = 'available'
";

$params = [];

// Lọc theo loại
if ($type_id > 0) {
    $sql .= " AND o.office_type_id = :type_id";
    $params[':type_id'] = $type_id;
}

// Tìm kiếm
if ($keyword !== '') {
    $sql .= " AND (
        o.name LIKE :kw_name
        OR o.district LIKE :kw_district
        OR o.address LIKE :kw_address
    )";

    $params[':kw_name']     = "%{$keyword}%";
    $params[':kw_district'] = "%{$keyword}%";
    $params[':kw_address']  = "%{$keyword}%";
}

$sql .= " ORDER BY o.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm văn phòng - Office Rental</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("includes/header.php"); ?>

<div class="container" style="margin-top: 80px; min-height: 500px;">
    <h3 class="page-header">
        <?php if(!empty($keyword)): ?>
            Kết quả tìm kiếm cho: "<strong><?= htmlspecialchars($keyword) ?></strong>"
        <?php elseif($type_id > 0): ?>
            Danh sách văn phòng theo loại
        <?php else: ?>
            Tất cả văn phòng
        <?php endif; ?>
    </h3>
    
    <?php if (count($results) == 0): ?>
        <div class="alert alert-warning text-center">
            <i class="fa fa-search-minus fa-2x"></i><br>
            Không tìm thấy văn phòng nào phù hợp với yêu cầu của bạn.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($results as $item): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="thumbnail" style="height: 400px; overflow: hidden; position: relative;">
                        <a href="detail.php?id=<?= $item['id'] ?>" style="display: block; height: 200px; overflow: hidden;">
                            <img src="assets/images/office/<?= $item['image'] ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;" 
                                 onmouseover="this.style.transform='scale(1.1)'" 
                                 onmouseout="this.style.transform='scale(1)'"
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        </a>
                        
                        <span style="position: absolute; top: 10px; right: 10px; background: rgba(217, 83, 79, 0.9); color: white; padding: 3px 8px; font-size: 11px; border-radius: 3px;">
                            <?= $item['type_name'] ?>
                        </span>

                        <div class="caption">
                            <h4 style="height: 44px; overflow: hidden; margin-top: 5px; font-size: 16px; line-height: 1.4;">
                                <a href="detail.php?id=<?= $item['id'] ?>" style="color: #333; text-decoration: none; font-weight: bold;">
                                    <?= $item['name'] ?>
                                </a>
                            </h4>
                            
                            <p style="color: #d9534f; font-weight: bold; font-size: 16px; margin-bottom: 5px;">
                                <?= number_format($item['price_month']) ?> VNĐ <small class="text-muted">/tháng</small>
                            </p>
                            
                            <p style="color: #777; font-size: 13px; margin-bottom: 10px;">
                                <i class="fa fa-building"></i> <?= $item['area'] ?>m² | 
                                <i class="fa fa-users"></i> <?= $item['capacity'] ?> người
                            </p>
                            
                            <a href="detail.php?id=<?= $item['id'] ?>" class="btn btn-primary btn-block">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>