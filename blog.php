<?php
session_start();
// Kết nối database từ cấu trúc mới
require_once(__DIR__ . "/config/database.php");

// Lấy danh sách bài viết mới nhất
$blogs = [];
try {
    $sql = "SELECT * FROM blogs ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Nếu chưa có bảng blogs hoặc lỗi kết nối
    $blogs = [];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Blog & Tin tức - Office Rental</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include("includes/header.php"); ?>

    <div class="page-banner" style="background: url('assets/images/banner/banner.jpg') no-repeat center center; background-size: cover; padding: 60px 0; text-align: center; color: #fff; margin-bottom: 40px; position: relative;">
        <div class="overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5);"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <h1 style="font-weight: bold; text-transform: uppercase;">Tin Tức & Sự Kiện</h1>
            <p>Cập nhật những thông tin mới nhất về thị trường văn phòng</p>
        </div>
    </div>

    <div class="container" style="min-height: 500px;">
        <?php if (count($blogs) > 0): ?>
            <div class="row">
                <?php foreach ($blogs as $blog): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="blog-card">
                            <a href="blog_detail.php?id=<?= $blog['id'] ?>" class="blog-img-link">
                                <img src="assets/images/blogs/<?= htmlspecialchars($blog['image']) ?>" 
                                     alt="<?= htmlspecialchars($blog['title']) ?>" 
                                     class="blog-img"
                                     onerror="this.src='https://via.placeholder.com/400x250?text=News+Image'">
                            </a>
                            <div class="blog-body">
                                <div class="blog-date">
                                    <i class="fa fa-calendar"></i> <?= date('d/m/Y', strtotime($blog['created_at'])) ?>
                                </div>
                                <h4 class="blog-title">
                                    <a href="blog_detail.php?id=<?= $blog['id'] ?>"><?= htmlspecialchars($blog['title']) ?></a>
                                </h4>
                                <p class="blog-desc">
                                    <?= substr(strip_tags($blog['content']), 0, 100) ?>...                                </p>
                                <a href="blog_detail.php?id=<?= $blog['id'] ?>" class="btn btn-default btn-sm">Đọc tiếp &rarr;</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                <i class="fa fa-newspaper-o fa-2x"></i><br>
                Hiện chưa có bài viết nào được đăng tải.
            </div>
        <?php endif; ?>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>