
@extends('admin.layouts.index')
@section('content')
<h2 style="">SINH VIÊN: Danh sách</h2>
<table class="table table-hover">
    
    <thead class="text-center">
        <th>ID</th>
        <th>Mã SV</th>
        <th  class="text-start">Tên Sinh Viên</th>
        <th>Giới Tính</th>
        <th>Ngày Sinh</th>
        <th class="text-start">Tên Ngành</th>
        <th>Xóa</th>
        <th>Sửa</th>
    </thead>
    <tbody class="text-center">
        @foreach($sinhvien as $n)
        <tr>
        <td>{{$n ->ID}}</td>
        <td>{{$n ->MASV}}</td>
        <td class="text-start">{{$n ->HOTENSV}}</td>
        <td>{{$n ->GIOITINH}}</td>
        <td>{{\Carbon\Carbon::parse($n->NGAYSINH)->format('d-m-Y')}}</td>
        <td class="text-start">{{$n ->NGANH -> TEN }}</td>

        <td><a href="xoa/{{$n-> ID}}"><i class="fas fa-trash"></i> Xóa</a></td>
        <td><a href="sua/{{$n-> ID}}"><i class="fas fa-edit"></i> Sửa</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
    @if(session('thongbao'))
        <div class="alert alert-success">
            {{session('thongbao')}}
        </div>
    @endif

@endsection()