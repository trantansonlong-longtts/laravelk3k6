<!-- Kiểm tra người dung đã đăng nhập hay chưa -->
<?php
session_start(); //Bắt đsầu phiên làm việu của session

//kiểm tra nếu chưa đăng nhập thì điều hướng về trang login
//ngược lại (đã đăng nhập) thì cho vào trang index để quản trị
if (!$_SESSION['user_id']) {
	header('location: login.php');
	exit;
}

?>