@extends('admin.layouts.index')
@section('content')
<div style="margin-left: 30px;">
<h2 style="">Sinh Viên: <smal>Sửa</smal></h2>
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

<form action="{{$sinhvien -> ID}}" method="post">
    @csrf

    <div class="form-group">
      <label for="masv">Mã Sinh Viên :</label>
      <input type="text" class="form-control" id="masv" value="{{$sinhvien -> MASV}}" disabled>
      <!-- Giống như form Sửa Ngành, chúng ta không cho phép sửa Mã -->
    </div>

    <div class="form-group">
      <label for="hotensv">Họ Tên Sinh Viên</label>
      <input type="text" class="form-control" id="hotensv" name="hotensv" value="{{$sinhvien -> HOTENSV}}">
    </div>

    <div class="form-group">
      <label for="gioitinh">Giới Tính</label>
      <select class="form-control" id="gioitinh" name="gioitinh">
        <option value="Nam" {{ $sinhvien->GIOITINH == 'Nam' ? 'selected' : '' }}>Nam</option>
        <option value="Nữ" {{ $sinhvien->GIOITINH == 'Nữ' ? 'selected' : '' }}>Nữ</option>
      </select>
    </div>

    <div class="form-group">
      <label for="ngaysinh">Ngày Sinh</label>
      <!-- Cần format lại ngày tháng từ datetime sang Y-m-d cho input type="date" -->
      <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" value="{{ $sinhvien->NGAYSINH ? \Carbon\Carbon::parse($sinhvien->NGAYSINH)->format('Y-m-d') : '' }}">
    </div>

    <div class="form-group">
      <label for="id_nganh">Ngành Học</label>
      <select class="form-control" id="id_nganh" name="id_nganh">
        <option value="" disabled>-- Chọn ngành học --</option>
        <!-- Vòng lặp này lấy từ SinhVienController@getSua -->
        @if(isset($nganh))
            @foreach($nganh as $n)
                <option value="{{ $n->ID }}" {{ $sinhvien->ID_NGANH == $n->ID ? 'selected' : '' }}>
                    {{ $n->TEN }} (Mã: {{ $n->MANGANH }})
                </option>
            @endforeach
        @endif
      </select>
    </div>

    <div class="row" style="padding-top: 20px">
      <div class="col-md-3"></div>
      <div class="col-md-2"> 
        <input type="submit" value="Lưu sinh viên" class="btn btn-success">
      </div>
      <div class="col-md-2">
        <input type="reset" value="Nhập lại" class="btn btn-danger">
      </div>
      <div class="col">
       
        <a href="../danhsach" class="btn btn-primary">Xem danh sách</a>
      </div>
      <div class="col-md-3"></div>
    </div>
  </form>

</div>
@endsection