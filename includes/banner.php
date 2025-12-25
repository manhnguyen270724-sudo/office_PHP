<?php
// includes/banner.php
require_once(__DIR__ . "/../config/database.php");

// 1. Lấy danh sách banner từ bảng 'banners' trong DB mới
$slides = [];
try {
    // Chỉ lấy những banner có position là 'slider' và đang hoạt động (status=1)
    $stmt = $conn->prepare("SELECT * FROM banners WHERE position = 'slider' AND status = 1 ORDER BY id DESC");
    $stmt->execute();
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Nếu lỗi thì bỏ qua, không hiển thị slide
}
?>

<?php if (count($slides) > 0): ?>
    <div id="home-carousel" class="carousel slide" data-ride="carousel">
        
        <ol class="carousel-indicators">
            <?php foreach ($slides as $index => $slide): ?>
                <li data-target="#home-carousel" data-slide-to="<?= $index ?>" class="<?= $index == 0 ? 'active' : '' ?>"></li>
            <?php endforeach; ?>
        </ol>

        <div class="carousel-inner" role="listbox">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="item <?= $index == 0 ? 'active' : '' ?>">
                    <img src="assets/images/banner/<?= htmlspecialchars($slide['image']) ?>" 
                         alt="<?= htmlspecialchars($slide['title']) ?>" 
                         class="img-responsive">
                    <div class="carousel-caption">
                        <h3><?= htmlspecialchars($slide['title']) ?></h3>
                        <?= htmlspecialchars($banner['description'] ?? '') ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a class="left carousel-control" href="#home-carousel" role="button" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="right carousel-control" href="#home-carousel" role="button" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
<?php endif; ?>
