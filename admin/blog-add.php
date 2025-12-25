<?php
// admin/blog-add.php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-dashboard">
            <div class="card-header bg-white py-3">
                <h5 class="m-0">Viết bài mới</h5>
            </div>
            <div class="card-body">
                <form action="blog-add-back.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề bài viết <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Nhập tiêu đề hấp dẫn...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh đại diện <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nội dung chi tiết</label>
                        <textarea name="content" class="form-control" rows="10" required placeholder="Viết nội dung ở đây..."></textarea>
                    </div>

                    <div class="text-end">
                        <a href="blog-list.php" class="btn btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save"></i> Đăng bài</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
