@extends('admin.layouts.index')
@section('content')
<div style="margin-left: 30px;">
<h2 style="">Sinh Viên: <smal>Thêm</smal></h2>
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
<form action="them" method="post">
    @csrf

    <div class="form-group">
      <label for="masv">Mã Sinh Viên :</label>
      <input type="text" class="form-control" id="masv" name="masv" value="{{ old('masv') }}">
    </div>

    <div class="form-group">
      <label for="hotensv">Họ Tên Sinh Viên</label>
      <input type="text" class="form-control" id="hotensv" name="hotensv" value="{{ old('hotensv') }}">
    </div>

    <div class="mb-3">
      <label for="gioitinh" class="form-label">Giới Tính</label>
      <!-- Dùng "form-select" thay cho "form-control" khi dùng thẻ <select> -->
      <select class="form-select" id="gioitinh" name="gioitinh">
          <option value="" disabled selected>-- Chọn giới tính --</option>
          
          <!-- Logic "old()" của Laravel vẫn giữ nguyên y hệt -->
          <option value="Nam" {{ old('gioitinh') == 'Nam' ? 'selected' : '' }}>Nam</option>
          <option value="Nữ" {{ old('gioitinh') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
      </select>
    </div>

    <div class="form-group">
      <label for="ngaysinh">Ngày Sinh</label>
      <input type="date" class="form-control" id="ngaysinh" name="ngaysinh" value="{{ old('ngaysinh') }}">
    </div>

    <div class="form-group">
      <label for="id_nganh">Ngành Học</label>
      <select class="form-control" id="id_nganh" name="id_nganh">
        <option value="" disabled selected>-- Chọn ngành học --</option>
        <!-- Vòng lặp này lấy từ SinhVienController@getThem -->
        @if(isset($nganh))
            @foreach($nganh as $n)
                <option value="{{ $n->ID }}" {{ old('id_nganh') == $n->ID ? 'selected' : '' }}>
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
        <a href="danhsach" class="btn btn-primary">Xem danh sách</a>
      </div>
      <div class="col-md-3"></div>
    </div>
  </form>

</div>
@endsection