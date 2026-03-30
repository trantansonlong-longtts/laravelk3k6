<!DOCTYPE html>
<html>
    <head>
        <title>Login Form</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    </head>

    <body>
    <?php
    // Yêu cầu tệp kết nối và bắt đầu session ở trên cùng
    require_once 'dbcon.php';
    session_start();

    // Khởi tạo biến $mess để tránh lỗi
    $mess = ""; 

    // CHỈ xử lý đăng nhập KHI người dùng nhấn nút (gửi POST)
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        
        // 1. Lấy dữ liệu
        //Nếu biến $_POST["username"] tồn tại thì lấy giá trị nhận được, ngược lại trả về chuỗi rỗng ''
        $username = trim($_POST["username"] ?? ''); //Nhận dữ liệu từ form gửi lên
        $password = trim($_POST["password"] ?? ''); //Trim() loại bỏ khoảng trắng thừa đầu cuối chuỗi
    
        // 2. Kiểm tra nếu bỏ trống
        //Nếu Username hoặc password là ""
        if($username === '' || $password ===''){ //===so sánh giá trị cà kiểu dữ liệu
            $mess = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
        } else {
            // 3. Nếu không trống -> Truy vấn CSDL
            //chuẩn bị câu truy vấn kiểm tk có trong csdl không
            $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
            if(!$stmt){
                //Nếu prepare câu lệnh lỗi, không thể tạo câu truy vấn (lỗi cú pháp, lỗi không thấy table, thuộc tính
                die("Lỗi truy vấn ". $conn->error);
            }
            
            //Câu lệnh SQL không bị lỗi
            // SỬA LỖI 1: "binrd_param" -> "bind_param"
            $stmt->bind_param('s', $username); 
            $stmt->execute();
            $stmt->store_result();

            // 4. Xử lý kết quả
            //có user trong database
            if($stmt->num_rows === 1){
                //kiem tra mat khau
                //bind_result không lấy dữ liệu ngay, chỉ gắn kết biến với dữ liệu trả về của câu truy vấn
                //$user_id nhận giá trị id, $hashed_password nhận giá trị cột password
                $stmt->bind_result($user_id, $hashed_password);
                $stmt->fetch();

                //so sánh mật khẩu với mật khẩu trong database đã mã hoá
                if(password_verify($password, $hashed_password)){
                    // ĐĂNG NHẬP THÀNH CÔNG
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $username;
                    
                    header('location: index.php');
                    exit; // Luôn exit sau khi chuyển hướng
                } else {
                    //sai pass
                    $mess = "Mật khẩu không đúng!";
                }
            } else {
                //không tìm thấy username trong DB
                $mess = "Tên đăng nhập không đúng!";
            }
            
            // Đóng statement
            $stmt->close();
        }
    } // <-- Dấu } này đóng 'if($_SERVER['REQUEST_METHOD'] == 'POST')'

    // Đóng kết nối CSDL (sau khi đã xử lý xong)
    $conn->close();
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login Form</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        
        <style>
            .error-message {
                background-color: #f8d7da;
                color: #721c24;
                padding: 10px;
                border-radius: 5px;
                margin-bottom: 15px;
                text-align: center;
                font-weight: bold;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-offset-3 col-md-6">
                    <form method="POST">
                        <div class="text-center">
                            <h3>Login Form</h3>
                            <img width="100" height="100" src="img/avatar.png" class="avatar">
                        </div>
                         <?php if (!empty($mess)): ?>
                            <div class="error-message">
                                <?php echo $mess; ?>
                            </div>
                        <?php endif; ?>
                       
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter User name" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Enter Password" class="form-control" required>
                        </div>
                        
                        <input type="submit" class="btn btn-primary" value="Login">
                        <input type="reset" class="btn btn-info" value="Cancel">
                        
                        <a href="register.php">Sign Up (If you do not already have an account)</a>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>