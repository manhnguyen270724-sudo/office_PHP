<?php
// admin/blog-list.php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// Lấy danh sách bài viết từ mới nhất đến cũ nhất
$sql = "SELECT * FROM blogs ORDER BY created_at DESC";
try {
    $blogs = $conn->query($sql)->fetchAll();
} catch (PDOException $e) {
    $blogs = [];
}
?>

<div class="card card-dashboard">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0"><i class="fa-solid fa-newspaper"></i> Quản lý Tin tức</h5>
        <a href="blog-add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Viết bài mới</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-3" width="100">Hình ảnh</th>
                    <th>Tiêu đề bài viết</th>
                    <th>Ngày đăng</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($blogs) > 0): ?>
                    <?php foreach ($blogs as $item): ?>
                    <tr>
                        <td class="ps-3">
                            <img src="../assets/images/blogs/<?= $item['image'] ?>" 
                                 style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;"
                                 onerror="this.src='../assets/images/no-image.jpg'">
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($item['title']) ?></strong><br>
                            <small class="text-muted">ID: #<?= $item['id'] ?></small>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="#" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                            
                            <a href="blog-delete.php?id=<?= $item['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirmDelete('Bạn có chắc muốn xóa bài viết này?')">
                               <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Chưa có bài viết nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
