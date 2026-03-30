<?php
require_once 'dbcon.php';
$username = $_POST["username"];
$password = $_POST["password"];
$email = $_POST["email"];

$sql = "Insert into users (username, password, email) value ('$username', '$password', '$email')";

if(mysqli_query($conn, $sql)){
    echo "Nhận dữ liệu thành công";
} else {
    echo "Nhận dữ liệu lỗi";
}

mysqli_close($conn);
?>