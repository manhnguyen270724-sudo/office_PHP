<?php
// admin/includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Kiểm tra đăng nhập (Bỏ comment dòng dưới nếu bạn đã làm chức năng đăng nhập)
// if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') { header('Location: ../user/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* CSS nhúng nhanh để chia cột sidebar */
        body { display: flex; min-height: 100vh; background: #f8f9fa; }
        .sidebar { width: 250px; background: #343a40; color: #fff; min-height: 100vh; padding: 20px; }
        .sidebar a { color: #cfd8dc; text-decoration: none; display: block; padding: 10px; margin-bottom: 5px; border-radius: 5px; }
        .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: #fff; }
        .main-content { flex: 1; padding: 20px; }
        .card-dashboard { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center mb-4"><i class="fa-solid fa-user-shield"></i> Admin</h3>
    
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">
        <i class="fa-solid fa-gauge"></i> Tổng quan
    </a>
    
    <a href="office-list.php" class="<?= strpos($_SERVER['PHP_SELF'],'office')!==false?'active':'' ?>">
        <i class="fa-solid fa-building"></i> Văn phòng
    </a>
    
    <a href="blog-list.php" class="<?= strpos($_SERVER['PHP_SELF'],'blog')!==false?'active':'' ?>">
        <i class="fa-solid fa-newspaper"></i> Bài viết
    </a>
    <a href="booking-list.php" class="<?= strpos($_SERVER['PHP_SELF'],'booking')!==false?'active':'' ?>">
        <i class="fa-solid fa-comments"></i> Tư vấn
    </a>
    <a href="../index.php" target="_blank" class="mt-4 border-top pt-3">
        <i class="fa-solid fa-earth-americas"></i> Xem trang web
    </a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Quản trị hệ thống</h4>
        <div class="user">Admin <i class="fa-solid fa-circle-user"></i></div>
    </div>
