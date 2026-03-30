@extends('admin.layouts.index')
@section('content')
    <h3>Đây là nội dung từ trang testtemple nhúng vào vị trí "@ yield('content')" trong file index.blade.php</h3>
    <h1>Danh sách sản phẩm</h1>
       
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Sản phẩm A</td>
                <td>100,000đ</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Sản phẩm B</td>
                <td>200,000đ</td>
            </tr>
        </tbody>
    </table>
@endsection()