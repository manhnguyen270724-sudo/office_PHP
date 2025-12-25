<?php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// Lấy danh sách loại để đổ vào Select box
$types = $conn->query("SELECT * FROM office_types")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-dashboard">
            <div class="card-header bg-white py-3">
                <h5 class="m-0">Thêm Văn Phòng Mới</h5>
            </div>
            <div class="card-body">
                <form action="office-add-back.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên văn phòng <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Loại văn phòng</label>
                            <select name="office_type_id" class="form-select">
                                <?php foreach($types as $t): ?>
                                    <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quận</label>
                            <select name="district" class="form-select">
                                <option value="Hải Châu">Hải Châu</option>
                                <option value="Thanh Khê">Thanh Khê</option>
                                <option value="Sơn Trà">Sơn Trà</option>
                                <option value="Ngũ Hành Sơn">Ngũ Hành Sơn</option>
                                <option value="Cẩm Lệ">Cẩm Lệ</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá thuê (VNĐ/tháng)</label>
                            <input type="number" name="price_month" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Diện tích (m2)</label>
                            <input type="number" name="area" step="0.1" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ chi tiết</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh đại diện</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="text-end">
                        <a href="office-list.php" class="btn btn-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary">Lưu lại</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
