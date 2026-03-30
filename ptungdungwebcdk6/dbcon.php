<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'mydb_cdk6';

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die ("connection loi.".mysqli_connect_error());
} else {
    //echo 'Ok, bạn đã kết nối được';
}
mysqli_set_charset($conn, "utf8");
?>