
@extends('admin.layouts.index')
@section('content')
<h2 style="">NGÀNH: Danh sách</h2>
<table class="table table-hover">
    
    <thead>
        <th>ID</th>
        <th>Mã Ngành</th>
        <th>Tên Ngành</th>
        <th>Xóa</th>
        <th>Sửa</th>
    </thead>
    <tbody>
        @foreach($nganh as $n)
        <tr>
        <td>{{$n ->ID}}</td>
        <td>{{$n ->MANGANH}}</td>
        <td>{{$n ->TEN}}</td>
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