

<!DOCTYPE html>
<html>
<head>
  <title>TIN TỨC TỔNG HỢP</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- 2. LINK FONT AWESOME 6 CSS -->
    <!-- Đây là link CSS của Font Awesome 6.5.2 (cho các icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    
    @include('admin.layouts.header')
    @include('admin.layouts.nav')
    
    <div class="container" style="padding-top: 15px;padding-bottom: 15px;">
        @yield('content') <!-- Nhúng nội dung từ các trang chức năng khác -->  
    </div>
    @include('admin.layouts.footer')
</body>
</html>