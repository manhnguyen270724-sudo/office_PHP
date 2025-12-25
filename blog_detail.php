<?php
session_start();
// 1. Kết nối Database (Theo cấu trúc mới)
require_once(__DIR__ . "/config/database.php");

// 2. Kiểm tra ID bài viết trên URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: blog.php");
    exit;
}

$id = intval($_GET['id']);

// 3. Lấy thông tin bài viết
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = :id");
$stmt->execute(['id' => $id]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu không tìm thấy bài viết -> Quay về trang danh sách
if (!$blog) {
    header("Location: blog.php");
    exit;
}

// 4. (Tùy chọn) Lấy bài viết liên quan (3 bài mới nhất trừ bài đang xem)
$sqlRel = "SELECT * FROM blogs WHERE id != :id ORDER BY created_at DESC LIMIT 3";
$stmtRel = $conn->prepare($sqlRel);
$stmtRel->execute(['id' => $id]);
$relatedBlogs = $stmtRel->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($blog['title']) ?> - Office Rental</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* CSS riêng cho trang chi tiết bài viết */
        .blog-header { margin-bottom: 30px; }
        .blog-meta { color: #888; font-size: 14px; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .blog-content { font-size: 16px; line-height: 1.8; text-align: justify; color: #333; margin-bottom: 50px; }
        .blog-content img { max-width: 100%; height: auto; display: block; margin: 20px auto; border-radius: 5px; }
        
        /* Bài viết liên quan */
        .related-section { background: #f9f9f9; padding: 40px 0; margin-top: 40px; }
        .related-card { background: #fff; margin-bottom: 20px; border: 1px solid #ddd; }
        .related-img { width: 100%; height: 180px; object-fit: cover; }
        .related-body { padding: 15px; }
        .related-title { font-size: 16px; font-weight: bold; margin-top: 0; height: 40px; overflow: hidden; }
        .related-title a { color: #333; }
    </style>
</head>
<body>

    <?php include("includes/header.php"); ?>

    <div style="background: #f4f4f4; padding: 20px 0; border-bottom: 1px solid #e1e1e1;">
        <div class="container">
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="blog.php">Blog & Tin tức</a></li>
                <li class="active">Chi tiết bài viết</li>
            </ul>
        </div>
    </div>

    <div class="container" style="margin-top: 40px;">
        <div class="row">
            <div class="col-md-9">
                <div class="blog-header">
                    <h1 style="font-weight: bold; margin-top: 0; line-height: 1.4;"><?= htmlspecialchars($blog['title']) ?></h1>
                </div>

                <div class="blog-meta">
                    <i class="fa fa-calendar"></i> <?= date('d/m/Y', strtotime($blog['created_at'])) ?>
                    &nbsp;|&nbsp; 
                    <i class="fa fa-user"></i> Admin
                </div>

                <img src="assets/images/blogs/<?= htmlspecialchars($blog['image']) ?>" 
                     class="img-responsive" 
                     style="width: 100%; margin-bottom: 30px; border-radius: 5px;"
                     onerror="this.src='https://via.placeholder.com/900x500?text=Blog+Image'">

                <div class="blog-content">
                    <?= nl2br($blog['content']) ?>
                </div>
                
                <hr>
                <div style="margin-bottom: 30px;">
                    <strong>Chia sẻ: </strong> 
                    <a href="#" class="btn btn-primary btn-xs"><i class="fa fa-facebook"></i> Facebook</a>
                    <a href="#" class="btn btn-info btn-xs"><i class="fa fa-twitter"></i> Twitter</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-default">
                    <div class="panel-heading">Dịch vụ nổi bật</div>
                    <div class="panel-body">
                        <ul class="list-unstyled">
                            <li style="margin-bottom: 10px;"><i class="fa fa-check text-success"></i> <a href="search.php?type=1">Văn phòng hạng A</a></li>
                            <li style="margin-bottom: 10px;"><i class="fa fa-check text-success"></i> <a href="search.php?type=3">Văn phòng trọn gói</a></li>
                            <li style="margin-bottom: 10px;"><i class="fa fa-check text-success"></i> <a href="search.php?type=4">Coworking Space</a></li>
                        </ul>
                    </div>
                </div>
                
                <img src="https://via.placeholder.com/300x400?text=Quang+Cao" class="img-responsive" style="width: 100%;">
            </div>
        </div>
    </div>

    <div class="related-section">
        <div class="container">
            <h3 style="border-left: 5px solid #d9534f; padding-left: 10px; margin-bottom: 20px;">Bài viết khác</h3>
            <div class="row">
                <?php foreach ($relatedBlogs as $rel): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="related-card">
                        <a href="blog_detail.php?id=<?= $rel['id'] ?>">
                            <img src="assets/images/blogs/<?= $rel['image'] ?>" class="related-img" onerror="this.src='https://via.placeholder.com/300x200'">
                        </a>
                        <div class="related-body">
                            <h4 class="related-title">
                                <a href="blog_detail.php?id=<?= $rel['id'] ?>"><?= htmlspecialchars($rel['title']) ?></a>
                            </h4>
                            <a href="blog_detail.php?id=<?= $rel['id'] ?>" class="text-danger" style="font-size: 13px;">Xem ngay &rarr;</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</body>
</html>