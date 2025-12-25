<?php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// Lấy danh sách văn phòng + Tên loại văn phòng
$sql = "SELECT o.*, t.name as type_name 
        FROM offices o 
        LEFT JOIN office_types t ON o.office_type_id = t.id 
        ORDER BY o.id DESC";
$offices = $conn->query($sql)->fetchAll();
?>

<div class="card card-dashboard">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="m-0">Danh sách Văn phòng</h5>
        <a href="office-add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Thêm mới</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Hình ảnh</th>
                    <th>Tên văn phòng</th>
                    <th>Loại</th>
                    <th>Giá thuê</th>
                    <th>Trạng thái</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($offices as $item): ?>
                <tr>
                    <td class="ps-3">
                        <img src="../assets/images/office/<?= $item['image'] ?>" 
                             style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;"
                             onerror="this.src='../assets/images/no-image.jpg'">
                    </td>
                    <td>
                        <strong><?= $item['name'] ?></strong><br>
                        <small class="text-muted"><i class="fa-solid fa-location-dot"></i> <?= $item['district'] ?></small>
                    </td>
                    <td><span class="badge bg-info text-dark"><?= $item['type_name'] ?></span></td>
                    <td class="text-danger fw-bold"><?= number_format($item['price_month']) ?> đ</td>
                    <td>
                        <?= $item['status'] == 'available' 
                            ? '<span class="badge bg-success">Còn trống</span>' 
                            : '<span class="badge bg-secondary">Đã thuê</span>' ?>
                    </td>
                    <td class="text-center">
                        <a href="office-edit.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                        <a href="office-delete.php?id=<?= $item['id'] ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           onclick="return confirmDelete('Bạn chắc chắn muốn xóa văn phòng này?')">
                           <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
