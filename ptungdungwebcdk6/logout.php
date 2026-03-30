<?php
    session_start(); //bắt đầu phiên làm việc của sesion

    //hủy tất cả các biến session

    session_unset();

    //hủy phiên làm việc
    session_destroy();
    
    header('location: login.php');
    exit();



?>