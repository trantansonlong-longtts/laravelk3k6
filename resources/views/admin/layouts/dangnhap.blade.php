<!DOCTYPE html>
<html>
<head>
  <title>Viện công nghệ thông tin điện tử</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  
</head>
<body>
<div class="container" style="padding-top: 100px">
<div class="row">
<div class="content-blog">
<div class="col-md-offset-3 col-md-6">
<div class="panel panel-default">
<div class="panel-body">
<form action="dangnhap" method="post">
  @csrf
  <div class="text-center">
  <h3>Login Form</h3>
  <img width="100" height="100" src="{{asset('img/404_1.png')}}" alt="Avartar" class="avartar">
  </div>

  @if(count($errors) > 0)
    <div class="alert alert-danger">
      @foreach($errors->all() as $err)
        {{$err}}<br>
      @endforeach
    </div>
  @endif

  @if(session('thongbao'))
    <div class="alert alert-danger">
      {{session('thongbao')}}
    </div>
  @endif
 
  <div class="form-group">
    <lable>Email</lable>
    <input type="text" name="email" class="form-control" placeholder="Enter Email"  required>
  </div>
  <div class="form-group">
    <lable>Password</lable>
    <input type="password" name="password" placeholder="Enter Password" class="form-control" required>
  </div>
  <p style="align-content: center;">
    <button type="submit" class="btn btn-primary">Login</button><br>
    <a href="sign_up.php">Sign Up</a> (If you do not already have an account)
  </p>
    
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</body>
</html>