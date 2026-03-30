<?php 
require_once '../kiemtralogin.php';
require_once '../dbcon.php';

if($_SERVER['REQUEST_METHOD']== 'GET'){
	if (isset($_GET['id']) && is_numeric($_GET['id'])) {

		$maloai = intval($_GET['id']); //maloai đang muốn xóa
		//tìm trong database xem có tin tức nào tham chiếu đến loai tin đang muốn xóa
		$check_stmt = $conn -> prepare("SELECT COUNT(*) FROM TINTUC WHERE id_loaitin = ?");

		if ($check_stmt) { //câu lệnh SQL chuẩn không bị lỗi
      $check_stmt->bind_param('i',$maloai);
      $check_stmt->execute();
      $check_stmt->bind_result($count); //Gắn biến $count với kết quả trả về của câu truy vấn COUNT(*)
      $check_stmt->fetch();
      $check_stmt->close();

      if($count > 0){//đang có tin tức thuộc loại tin đang muốn xóa --> không cho xóa
      	$mess = 'Không thể xóa. Loại tin này đang có tin tức';
      	header('location: loaitin_quanly.php');
      }else{ //Loại tin đang muốn xóa không có tin tức nào
      	$stmt = $conn -> prepare("DELETE FROM loaitin WHERE maloai = ?");
      	if ($stmt) { //kiểm tra câu lệnh khong lỗi cú pháp
      		$stmt->bind_param('i',$maloai);
      		if ($stmt->execute()) { //câu lệnh thực thi thành công
      			$mess = 'Xóa thành công';
      			
      		} else{ //câu lệnh thực thi có lỗi
      			$mess = 'Lỗi khi thực hiện xóa'. $stmt->error;
      		}
     			$stmt->close();
      	} else{ //Câu lệnh stmt có lỗi cú pháp
      		$mess = 'Lỗi cú pháp câu lệnh xóa'. $conn->error;
      	}
      }
		} else{ //Câu lệnh check_stmt có lỗi cú pháp
			$mess = 'Lỗi cú pháp câu lệnh xóa'. $conn->error;
		}
	} else{ //$_GET['id] không hợp lệ
		$mess = 'ID xóa không hợp lệ';
	}
}

$conn->close();
header('location: loaitin_quanly.php?mess='.$mess);
exit();

?>