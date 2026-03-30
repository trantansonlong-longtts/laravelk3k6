<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  

<?php
    require_once '../kiemtralogin.php';
    require_once '../dbcon.php';
    include_once '../template/header.php';
    include_once '../template/nav.php';

    //xử lý form
    if($_SERVER['REQUEST_METHOD']== 'POST'){
        $maloai = isset($_POST['maloai']) ? intval($_POST['maloai']) : 0;
        $tenloai = isset($_POST['tenloai']) ? trim($_POST['tenloai']) : '';
        $trangthai = isset($_POST['trangthai']) ? $_POST['trangthai'] : 0;
    
     //kiểm tra dữ liệu nhập có đầy đủ và hợp lý không
        if (strlen($tenloai) > 100 || strlen($tenloai) < 3) {
            $error = "Vui lòng nhập tên loại ít nhất 3 ký tự, tối đa 100 ký tự";
        } else {
            $stmt = $conn->prepare("UPDATE loaitin SET tenloai = ?, trangthai = ? WHERE maloai = ?");
            if ($stmt) { //câu lệnh SQL chuẩn không bị lỗi
                $stmt->bind_param('sii', $tenloai, $trangthai, $maloai);
                if ($stmt->execute()) {
                    $mess = "Cập nhật thành công";
                    //$stmt->close();
                } else {
                    $error = "Lỗi: Cập nhật không thành công: ".$stmt->error;
                }
                $stmt->close();
            } else { //Câu SQL có lỗi
                $error = "Lỗi chuẩn bị câu lệnh SQL".$conn->error;
            }
        }
    }

//Đóng kết nối biến conn
//$conn->close();   
?>
<div class="container" style="padding-left: 50px; padding-right: 50px;">
    <h2>SỬA LOẠI TIN</h2>
    <form action="" method="post" class="form-horizontal">
        <?php
            if(isset($_GET['id']) && is_numeric($_GET['id'])){
                $id = intval($_GET['id']); //chuyển thành số nguyên tránh lỗi ịnection
                //tìm loại theo id này trong DB
                $stmt = $conn->prepare("SELECT * FROM loaitin WHERE maloai = ?");
                if ($stmt) { //câu lệnh SQL chuẩn không bị lỗi
                    $stmt->bind_param('i', $id);
                    $stmt->execute();//trả về true/false nếu thành công/không thành công
                    $result = $stmt->get_result(); // lấy kết quả truy vấn dạng một đối tượng
                    if ($row = $result->fetch_assoc()){//lấy 1 dòng từ bảng kết quả

                    
                
            
        ?>
        <div class="form-group">
            <label class="control-label col-sm-2" for="maloai">Mã loại:</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="maloai" value="<?php echo $row['maloai'] ?>" readonly>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-sm-2" for="tenloai">Tên loại:</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="tenloai" value="<?php echo $row['tenloai'] ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-sm-2" for="trangthai">Trạng thái:</label>
            <div class="col-sm-10">
                
                <label class="radio-inline">
                    <input type="radio" name="trangthai" value="1" <?php if ($row['trangthai']==1) echo 'checked'; ?> >Bật
                </label>
                
                <label class="radio-inline">
                    <input type="radio" name="trangthai" value="0" <?php if ($row['trangthai']==0) echo 'checked'; ?> >Tắt
                </label>
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-2">
                <button type="submit" class="btn btn-danger"> Cập nhật </button>
            </div>
            <div class="col-sm-2">
                <a href="loaitin_quanly.php" class="btn btn-info">Xem danh sách</a>
            </div>
        </div>
        
        <?php
                    }else {//không tìm thấy loại tin cần sửa
                        $mess ="không tìm thấy loại tin";
                        header("location: loaitin_quanly.php?mess=".urlencode($mess));
                    }
                } else { //câu lệnh SQL bị lỗi
                    $mess = "Lỗi tại câu truy vấn";
                    header("location: loaitin_quanly.php?mess=".urlencode($mess));
                }
                $stmt->close();
            } else { //Mã loại không hợp lệ
                $mess = "Mã loại cần cập nhật không hợp lệ hoặc không tồn tại";
                header("location: loaitin_quanly.php?mess=".urlencode($mess));
            }
            $conn->close();
            


        ?>

        <?php
            if(isset($mess)&& $mess!="") {//Biến $mess phải khởi tạo và phải khác rỗng thì mới có thông báo
        ?>
            <div class="alert alert-success">
                <strong>Thông Báo: </strong> <?php echo $mess?>.
            </div>
        <?php
            }
        ?>
        <?php
            if(isset($error)&& $error!="") {//Biến $mess phải khởi tạo và phải khác rỗng thì mới có thông báo
        ?>
            <div class="alert alert-danger">
                <strong>Chú ý: </strong> <?php echo $error?>.
            </div>
        <?php
            $error='';
            }
        ?>

        </form>
</div>
<?php
    include_once '../template/footer.php';
?>