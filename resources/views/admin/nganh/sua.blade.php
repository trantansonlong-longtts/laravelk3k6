@extends('admin.layouts.index')
@section('content')
<div style="margin-left: 30px;">
<h2 style="">NGÀNH: <smal>Sửa</smal></h2>
    @if(session('thongbao'))
        <div class="alert alert-success">
            {{session('thongbao')}}
        </div>
    @endif
   
    <!-- Hiện thông báo lỗi nếu validation phát có lỗi -->
    @if(count($errors)> 0) 
    <div class="alert alert-danger">
        @foreach($errors->all() as $err)
            {{$err}} <br>
        @endforeach
    </div>
    @endif

<form action="{{$nganh -> ID}}" method="post">
    @csrf

    <div class="form-group">
      <label for="manganh">Mã ngành :</label>
      <input type="text" class="form-control" id="manganh" value="{{$nganh -> MANGANH}}" disabled>
    </div>
    <div class="form-group">
      <label for="tennganh">Tên ngành</label>
      <input type="text" class="form-control" id="tennganh" name="tennganh" value="{{$nganh -> TEN}}">
    </div>

    <div class="row" style="padding-top: 20px">
      <div class="col-md-3"></div>
      <div class="col-md-2"> 
        <input type="submit" value="Lưu ngành" class="btn btn-success">
      </div>
      <div class="col-md-2">
        <input type="reset" value="Nhập lại" class="btn btn-danger">
      </div>
      <div class="col">
        <a href="../../nganh/danhsach" class="btn btn-primary">Xem danh sách</a>
      </div>
      <div class="col-md-3"></div>
    </div>
  </form>

</div>
@endsection