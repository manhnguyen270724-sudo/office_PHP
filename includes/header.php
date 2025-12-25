<?php
// model/header.php

// 1. Kết nối DB
require_once(__DIR__ . "/../config/database.php");

// 2. Khởi động session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Lấy menu loại văn phòng
$menuTypes = [];
try {
    $stmtMenu = $conn->query("SELECT id, name FROM office_types ORDER BY id ASC");
    $menuTypes = $stmtMenu->fetchAll();
} catch (PDOException $e) { }

// Kiểm tra từ khóa đang tìm kiếm (để giữ lại trong ô input)
$currentKeyword = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';
?>

<header class="main-header">
    <nav class="navbar navbar-default navbar-fixed-top">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">
                    <img src="assets/images/logo.png" alt="Office Rental" class="logo-img">
                </a>
            </div>

            <div class="collapse navbar-collapse" id="main-navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                        <a href="index.php">Trang chủ</a>
                    </li>
                    
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            Loại văn phòng <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($menuTypes as $type): ?>
                                <li>
                                    <a href="search.php?type=<?= $type['id'] ?>">
                                        <?= htmlspecialchars($type['name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>

                    <li class="<?= basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : '' ?>">
                        <a href="blog.php">Blog</a>
                    </li>
                </ul>

                <form class="navbar-form navbar-left" action="search.php" method="GET" role="search">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control search-input" placeholder="Tìm tên, quận..." value="<?= $currentKeyword ?>" required>
                        <div class="input-group-btn">
                            <button class="btn btn-default search-btn" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>

               <ul class="nav navbar-nav navbar-right">
                    <?php if (isset($_SESSION['user_name_login'])): ?>
                        <li class="dropdown user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-user-circle"></i> 
                                <?= htmlspecialchars($_SESSION['user_name_login']) ?> 
                                <span class="caret"></span>
                            </a>
                             <ul class="dropdown-menu">
                                <li><a href="profile.php"><i class="fa fa-history"></i> Lịch sử đặt xem</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="user/logout.php"><i class="fa fa-sign-out"></i> Đăng xuất</a></li>
                            </ul> 
                        </li>
                    <?php else: ?>
                         <li><a href="user/login.php"><i class="fa fa-sign-in"></i> Đăng nhập</a></li>
                        <li><a href="user/register.php"><i class="fa fa-user-plus"></i> Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<div class="header-spacer"></div>