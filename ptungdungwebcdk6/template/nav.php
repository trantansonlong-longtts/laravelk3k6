<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<div class="container mt-3">
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark rounded">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Logo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Trang chủ</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Quản Lý Loại Tin</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="loaitin_quanly.php">Xem Loại Tin</a></li>
                            <li><a class="dropdown-item" href="loaitin_them.php">Thêm loại tin</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Quản Lý Tin Tức</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="tintuc_quanly.php">Danh sach tin tức</a></li>
                            <li><a class="dropdown-item" href="tintuc_them.php">Thêm tin tức</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  href="profile.php">Edit Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../register.php"><span class="glyphicon glyphicon-user"></span> Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../login.php"><span class="glyphicon glyphicon-log-in"></span> Login</a>
                    </li>
                </ul>
            </div>
        </div>

            <?php
            // Kiểm tra xem người dùng ĐÃ đăng nhập chưa (bằng cách xem 'user_name' có tồn tại trong session không)
            if (isset($_SESSION['user_name'])) {
            ?>
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <a href="#"><span class="glyphicon glyphicon-user"></span>
                            User: <?php echo $_SESSION['user_name']; ?>
                        </a>
                    </li>
                    <li><a href="../logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
                </ul>
                
            <?php
            } else {
            ?>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="../register.php"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
                    <li><a href="../login.php"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
                </ul>
            <?php
            } // Kết thúc else
            ?>
            </div>
    </nav>
</div>
