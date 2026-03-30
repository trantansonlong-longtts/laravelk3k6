
<?php
    require_once '../kiemtralogin.php';
    require_once '../dbcon.php';
    include_once '../template/header.php';
    include_once '../template/nav.php';
?>
<div class="container" style="padding-left: 50px; padding-right: 50px;">
	<h2>QUẢN LÝ LOẠI TIN</h2>
  <!-- Hiển thị thông báo mess: thành công -->
  <?php
    if (isset($_GET['mess']) && $_GET['mess']!="") {
      $mess = $_GET['mess'];
  ?>
      <div class="alert alert-success">
          <strong>Thông báo: </strong><?php echo $mess ?>
      </div>
  <?php
  }
  ?>
    <div>
        <a href="loaitin_them.php" class="btn btn-primary">Thêm mới</a>
    </div>
    <table aligh="center" class="table">
      <tr>
        <th>Mã</th>
        <th>Tên loại</th>
        <th>Trạng thái</th>
        <th>Sửa</th>
        <th>Xóa</th>
      </tr>
      <?php
      $i=0; //thêm
      $sql = "SELECT * FROM LoaiTin"; //câu lệnh SQL

      $result = mysqli_query($conn, $sql); //chứa bảng trả về
      while ($row = mysqli_fetch_array($result)) { //đọc qua từng dòng trong bảng
      ?>
      <tr> 
        <td><?php echo htmlspecialchars($row['maloai'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?php echo htmlspecialchars($row['tenloai'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td>
          <?php echo $row['trangthai'] == 1 ? "Bật" : "Tắt"; ?>
        </td>
        <td>
          <a class="btn btn-warning btn-xs" href="loaitin_sua.php?id=<?php echo urlencode($row['maloai']); ?>">Sửa</a>
        </td>
        <td>
        <a class="btn btn-danger btn-xs" href="loaitin_xoa.php?id=<?php echo urlencode($row['maloai']); ?>" onclick=" return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</a>
        </td>
      </tr>
      <?php
      $i = $i +1; //thêm
      }
      ?>
    </table>
    <div style="margin-botom: 5px">
        <strong>Tổng số loại tin: </strong> <?php echo $i ?>
    </div>
</div>
<?php
    include_once '../template/footer.php';
?>