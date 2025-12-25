<?php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// Kiểm tra ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: office-list.php");
    exit;
}

$id = intval($_GET['id']);

// Lấy thông tin văn phòng
$stmt = $conn->prepare("SELECT * FROM offices WHERE id = :id");
$stmt->execute([':id' => $id]);
$office = $stmt->fetch();

if (!$office) {
    echo "Văn phòng không tồn tại.";
    require_once('includes/footer.php');
    exit;
}

// Lấy danh sách loại
$types = $conn->query("SELECT * FROM office_types")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-dashboard">
            <div class="card-header bg-white py-3">
                <h5 class="m-0">Chỉnh sửa Văn Phòng</h5>
            </div>
            <div class="card-body">
                <form action="office-edit-back.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $office['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên văn phòng <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($office['name']) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Loại văn phòng</label>
                            <select name="office_type_id" class="form-select">
                                <?php foreach($types as $t): ?>
                                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $office['office_type_id'] ? 'selected' : '' ?>>
                                        <?= $t['name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quận</label>
                            <select name="district" class="form-select">
                                <option value="Hải Châu" <?= $office['district'] == 'Hải Châu' ? 'selected' : '' ?>>Hải Châu</option>
                                <option value="Thanh Khê" <?= $office['district'] == 'Thanh Khê' ? 'selected' : '' ?>>Thanh Khê</option>
                                <option value="Sơn Trà" <?= $office['district'] == 'Sơn Trà' ? 'selected' : '' ?>>Sơn Trà</option>
                                <option value="Ngũ Hành Sơn" <?= $office['district'] == 'Ngũ Hành Sơn' ? 'selected' : '' ?>>Ngũ Hành Sơn</option>
                                <option value="Cẩm Lệ" <?= $office['district'] == 'Cẩm Lệ' ? 'selected' : '' ?>>Cẩm Lệ</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá thuê (VNĐ/tháng)</label>
                            <input type="number" name="price_month" class="form-control" value="<?= $office['price_month'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Diện tích (m2)</label>
                            <input type="number" name="area" step="0.1" class="form-control" value="<?= $office['area'] ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ chi tiết</label>
                        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($office['address']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh đại diện</label>
                        <?php if ($office['image']): ?>
                            <div class="mb-2">
                                <img src="../assets/images/office/<?= $office['image'] ?>" 
                                     style="width: 200px; height: auto; border-radius: 5px;"
                                     onerror="this.src='../assets/images/no-image.jpg'">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Để trống nếu không muốn thay đổi ảnh</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($office['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="available" <?= $office['status'] == 'available' ? 'selected' : '' ?>>Còn trống</option>
                            <option value="rented" <?= $office['status'] == 'rented' ? 'selected' : '' ?>>Đã thuê</option>
                        </select>
                    </div>

                    <div class="text-end">
                        <a href="office-list.php" class="btn btn-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
