<?php
    require_once './kiemtralogin.php';
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang Quản Trị</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      background-color: #f5f5f5;
    }

    .container {
      text-align: center;
    }

    h1 {
      font-size: 24px;
      color: darkblue;
      margin-bottom: 20px;
      font-family: 'Times New Roman', Times, serif;
    }

    .menu-item {
      display: flex; /* Tự cân đối phần tử cha và con*/
      align-items: center; /* Canh giữa khối */
      justify-content: start; /* */
      padding: 20px;
      margin: 10px 0;
      background-color: #e8e8e8;
      border: 3px solid green;
      border-radius: 8px; /* Bo góc*/
      width: 300px;
      text-decoration: none; /* Bỏ gạch chân liên kết */
      color: #333;
      font-size: 18px;
    }

    .menu-item img {
      width: 40px;
      height: 40px;
      margin-right: 15px;
    }

    .menu-item:hover {
      background-color: white;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>TRANG QUẢN TRỊ</h1>
    
    <a href="loaitin/loaitin_quanly.php" class="menu-item">
      <img src="./img/icon1.jpg" alt="Quản lý loại tin">
      Quản lý loại tin
    </a>
    
    <a href="tintuc/tintuc_quanly.php" class="menu-item">
      <img src="img/icon2.jpg" alt="Quản lý tin tức">
      Quản lý tin tức
    </a>
    
    <a href="nguoidung/nguoidung_quanly.php" class="menu-item">
      <img src="img/avatar.jpg" alt="Quản lý người dùng">
      Quản lý người dùng
    </a>
  </div>

</body>
</html>