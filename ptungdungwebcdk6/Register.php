<html>
  <head>
    <title>Thực hành phát triển ứng dung web</title>
    <meta name="viewport" content=width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  </head>
  <script>
      function validatePassword(){
        var password = document.getElementById('password').value;
        var repassword = document.getElementById('repassword').value;
        var message = document.getElementById('error-message'); //biến message trỏ vào đối tượng span: error-message
        if(password === repassword){
          message.textContent = ""; //xóa thông báo lỗi
          return true; // cho phép trang submit
        } else{
          message.textContent = "Password incorret"; //Hiển thị thông báo lỗi
          return false; // Không cho phép trang submit
        }
      }
    </script>

  <body>
    <?php
    require_once 'dbcon.php'; //Nhúng file kết nối dữ liệu
    //Đoạn này chỉ xử lý khi form gửi bàng phương thức POST (an toàn hơn GET cho thao tác đăng ký)
    if($_SERVER['REQUEST_METHOD']== 'POST'){
      $username = trim($_POST["username"]); //Nhận dữ liệu từ form gửi lên
      $password =  trim($_POST["password"]); //Trim() loại bỏ khoảng trắng thừ đầu cuối chuỗi
      $email = trim($_POST["email"]);

      //mã hóa password, dùng bcrypt: thuật toán mạnh trong mã hóa đảm bảo an toàn dữ liệu khi lưu
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      //Kiểm tra username hoặc email đã tồn tại hay chưa
      //sử dụng prepare statement để tránh lỗi tấn công Injection
      $stmt = $conn->prepare ("select id from users where username = ? or email = ?");
      $stmt -> bind_param("ss", $username, $email); //bind_param" gán biên đầu vào cho ?
      //ss: điều kiện cả hai biến phải là kiểu string (chuỗi)

      $stmt->execute(); //thực thi câu lệnh và lưu kết quả vào bộ nhớ tạm để có thể kiểm tra số dòng
      $stmt->store_result(); //bảng chứa kết quả

      if($stmt->num_rows > 0) //Tên đăng nhập hoặc email đã có người khác sử dụng rồi
        $mess = "Username or email already exists";
      else{ //nếu người dùng chưa tồn tại thì thêm vào database
        $stmt = $conn -> prepare ("Insert into users (username, password, email) values (?, ?, ?)");
        $stmt -> bind_param("sss", $username, $hashedPassword, $email);

        if($stmt-> execute()){ //Nếu thêm vào thành công thì điều hướng trang sang login để đăng nhập
          header('location: login.php');
          exit;
        } else {
          $mess = "Insert to database error"; //Nếu không thêm dữ liệu thành công, Thông báo lõi
        }
      }
      $stmt -> close(); 
      $conn -> close(); 

    }
  ?>
    <div class="container">
      <div style="width: 50%;  margin: 0 auto; ">
<h1>Register member</h1>
        <form action="" method="POST" onsubmit="return validatePassword()">

          <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" class="form-control" name="username">
          </div>
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" name="email">
          </div>
          <div class="form-group">
            <label for="pwd">Password:</label>
            <input type="password" class="form-control" name="password" id="password">
          </div>

          <div class="form-group">
            <label for="pwd">Re_Password:</label>
            <input type="password" class="form-control" name="repassword" id="repassword" placeholder="Nhập lại mật khẩu" required>
          </div>
          <!-- Thông báo khi 2 mật khẩu không trung -->
          <span id="error-message" style="color: red">  </span> <br><br>

          <!-- Thông báo khi username hoặc email đã tồn tại hoặc không đăng ký tài khoản thành công -->
          <?php
            if(isset($mess)&& $mess!="") {//Biến $mess phải khởi tạo và phải khác rỗng thì mới có thông báo
          ?>
              <div class="alert alert-danger">
                <strong>Info!</strong> <?php echo $mess?>.
              </div>
          <?php
            }

          ?>

          <div style="margin: 0 auto;">
            <button type="submit" class="btn btn-primary">Register</button>
            <a href="login.php" class="btn btn-info">Login</a>
          </div>
        </form>
      </div>
    </div>
  </body>
</html>