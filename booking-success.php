<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lịch thành công</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="icon" href="images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .success-container {
            text-align: center;
            margin-top: 100px;
            padding: 40px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .icon-check {
            font-size: 80px;
            color: #5cb85c;
            margin-bottom: 20px;
        }   
        .text-success {
            color: #5cb85c;
        }
    </style>
</head>
<body style="background-color: #f4f4f4;">

<?php include("includes/header.php"); ?>

<div class="container">
    <div class="success-container">
        <i class="glyphicon glyphicon-ok-circle icon-check"></i>
        <h2 class="text-success">GỬI YÊU CẦU THÀNH CÔNG!</h2>
        <p class="lead">Cảm ơn bạn đã quan tâm đến dịch vụ của Office DN.</p>
        <p>Nhân viên tư vấn của chúng tôi sẽ liên hệ với bạn qua số điện thoại <strong>để xác nhận lịch xem văn phòng</strong> trong vòng 30 phút làm việc.</p>
        
        <div style="margin-top: 30px;">
            <a href="index.php" class="btn btn-primary btn-lg">Quay về Trang chủ</a>
            <a href="search.php" class="btn btn-default btn-lg">Xem thêm văn phòng khác</a>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

</body>
</html>