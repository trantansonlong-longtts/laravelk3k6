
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
        $tenloai = isset($_POST['tenloai']) ? trim($_POST['tenloai']) : '';
        $trangthai = isset($_POST['trangthai']) ? $_POST['trangthai'] : 0;

        //kiểm tra dl nhập vào
        if(strlen($tenloai)>100 || strlen($tenloai)<3){
            $error ="vui lòng nhập từ 3-100 ký tự";

        }else{
            $stmt   = $conn->prepare("INSERT INTO loaitin (tenloai, trangthai) VALUES (?,?)");
            if($stmt) {
                $stmt->bind_param('si',$tenloai,$trangthai);
                if($stmt->execute()){
                    $mess ="thêm thành công";
                }else{
                    $error = "lỗi thêm không thành công".$stmt->error;
                }
                $stmt->close();
            }else{ //câu sql lỗi
                $error = "lỗi câu lênh SQL".$conn->error;
            }
        }
    }
    //đóng kết nối $conn
    $conn->close();

?>
<div class="container" style="padding-left: 50px; padding-right: 50px;">
	<h2>THÊM LOẠI TIN TỨC</h2>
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
    <form action="" method="post" class="form-horizontal">
        <div class="form-group">
            <label class="control-label col-sm-2" for="tenloai">Tên loại:</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" name="tenloai" id="tenloai" placeholder="Nhập tên loại" required>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-sm-2" for="trangthai">Trạng thái:</label>
            <div class="col-sm-10">
                <label class="radio-inline">
                    <input type="radio" name="trangthai" checked value="1" checked> Bật
                </label>
                <label class="radio-inline">
                    <input type="radio" name="trangthai" value="0"> Tắt
                </label>
            </div>
        </div>
        
        <div class="form-group">
                <div class="col-offset-2 col-sm-2">
                    <a href="loaitin_quanly.php" class="btn btn-info">Xem danh sách</a>
                </div>
                <div>
                    <button type="submit" class="btn btn-danger"> Lưu </button>
                </div>
        </div>

    </form>
    
</div>
<?php
    include_once '../template/footer.php';
?>