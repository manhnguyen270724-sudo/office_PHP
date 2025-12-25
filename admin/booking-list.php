<?php
require_once(__DIR__ . '/../config/database.php');
require_once('includes/header.php');

// 1. Xử lý khi Admin nhấn nút "Phân công" (Cập nhật nhân viên)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['assign_staff'])) {
    $booking_id = $_POST['booking_id'];
    $staff_id = $_POST['staff_id'];
    
    $stmt = $conn->prepare("UPDATE booking_requests SET assigned_staff = :staff_id, status = 'processing' WHERE id = :id");
    $stmt->execute(['staff_id' => $staff_id, 'id' => $booking_id]);
    
    echo "<script>alert('Đã phân công thành công!'); window.location.href='booking-list.php';</script>";
}

// 2. Lấy danh sách Nhân viên (Staff) để đổ vào menu chọn
$staffs = $conn->query("SELECT id, fullname FROM users WHERE role = 'staff'")->fetchAll();

// 3. Lấy danh sách Booking kèm tên nhân viên đang phụ trách
$sql = "SELECT b.*, o.name as office_name, u.fullname as staff_name 
        FROM booking_requests b
        LEFT JOIN offices o ON b.office_id = o.id
        LEFT JOIN users u ON b.assigned_staff = u.id
        ORDER BY b.created_at DESC";
$bookings = $conn->query($sql)->fetchAll();
?>

<div class="card card-dashboard">
    <div class="card-header bg-white py-3">
        <h5 class="m-0"><i class="fa-solid fa-list-check"></i> Quản lý Yêu cầu Đặt lịch</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Khách hàng</th>
                    <th>Văn phòng quan tâm</th>
                    <th>Ngày gửi</th>
                    <th>Trạng thái</th>
                    <th>Nhân viên phụ trách</th> <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($bookings as $item): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($item['customer_name']) ?></strong><br>
                        <small><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($item['customer_phone']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($item['office_name']) ?></td>
                    <td><?= date('d/m H:i', strtotime($item['created_at'])) ?></td>
                    <td>
                        <?php if($item['status']=='pending'): ?>
                            <span class="badge bg-warning text-dark">Chờ xử lý</span>
                        <?php elseif($item['status']=='processing'): ?>
                            <span class="badge bg-primary">Đang tư vấn</span>
                        <?php elseif($item['status']=='won'): ?>
                            <span class="badge bg-success">Đã chốt</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Hủy/Thất bại</span>
                        <?php endif; ?>
                    </td>
                    
                    <td>
                        <form method="POST" action="" style="display:flex; gap:5px;">
                            <input type="hidden" name="booking_id" value="<?= $item['id'] ?>">
                            
                            <select name="staff_id" class="form-select form-select-sm" style="width: 130px;">
                                <option value="">-- Chọn --</option>
                                <?php foreach($staffs as $staff): ?>
                                    <option value="<?= $staff['id'] ?>" <?= $item['assigned_staff'] == $staff['id'] ? 'selected' : '' ?>>
                                        <?= $staff['fullname'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            
                            <button type="submit" name="assign_staff" class="btn btn-sm btn-outline-primary" title="Lưu phân công">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                    </td>

                    <td>
                        <a href="booking-detail.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>
