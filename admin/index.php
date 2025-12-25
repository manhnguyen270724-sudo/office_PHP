<?php
// admin/index.php
// Trỏ đúng về file config ở thư mục cha
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// Đếm số lượng văn phòng
$countOffice = $conn->query("SELECT COUNT(*) FROM offices")->fetchColumn();
// Đếm số lượng bài viết (blog)
$countBlog = $conn->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-dashboard bg-primary text-white p-4">
            <h3><?= $countOffice ?></h3>
            <p>Văn phòng đang cho thuê</p>
            <a href="office-list.php" class="text-white">Xem chi tiết &rarr;</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard bg-success text-white p-4">
            <h3><?= $countBlog ?></h3>
            <p>Bài viết tin tức</p>
            <a href="blog-list.php" class="text-white">Xem chi tiết &rarr;</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard bg-warning text-dark p-4">
            <h3>Liên hệ</h3>
            <p>Yêu cầu tư vấn</p>
            <a href="booking-list.php" class="text-white">Xem chi tiết &rarr;</a>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
