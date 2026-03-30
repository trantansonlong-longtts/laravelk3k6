<div class="container mt-3">
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark" style="border-radius: 10px;">
        <div class="container-fluid"><img width="50" height="50" src="{{asset('img/book.png')}}">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navNganh" role="button" data-bs-toggle="dropdown">
                            Quản Lý Ngành
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../../admin/nganh/danhsach">Xem Danh Sách Ngành</a></li>
                            <li><a class="dropdown-item" href="../../admin/nganh/them">Thêm loại Ngành</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navSinhVien" role="button" data-bs-toggle="dropdown">
                            Quản Lý Sinh Viên
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="../../admin/sinhvien/danhsach">Xem Danh Sách Sinh Viên</a></li>
                            <li><a class="dropdown-item" href="../../admin/sinhvien/them">Thêm Sinh Viên</a></li>
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    @if(Auth::check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navUser" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> User: {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user-edit"></i> Edit Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="../../admin/layouts/dangxuat">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fas fa-user-plus"></i> Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fas fa-sign-in-alt"></i> Login</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</div>