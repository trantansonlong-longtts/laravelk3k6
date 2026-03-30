<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('mkularavel', function(){
    return "Xin chao ban! Day la trang laravel";
});
Route::get('hoc/laravel', function(){
    echo "<h2> cach dat ten cho route tham chiếu nội dung</h2>";
});

//Route có truyền tham số
Route::get('myroute/{ten}', function($ten){
    echo "chao ban ", $ten;
});

//Route có truyền tham số là dãy số từ o-9, 4 ký tự
Route::get('myroute1/{so}', function($so){
    echo "năm: ", $so;
}) -> where(['nam' => '[0-9]{4}']);

//Route có truyền tham số là dãy số từ o-9, không giới hạn
Route::get('myroute2/{so}', function($so){
    echo "năm: ", $so;
}) -> where(['nam' => '[0-9]+']);

//Route có truyền tham số là ký tự (3-5 ký tự)
Route::get('myroute3/{bien}', function($bien){
    echo "Chào: ", $bien;
}) -> where(['bien' => '[a-zA-Z]{3,5}']);

//ROUTE GROUP
Route::group(['prefix' => 'gioitinh'], function(){
    Route::get('nam', function(){
        return "Ban đang gọi route nam";
    });
    Route::get('nu', function(){
        return "Ban đang gọi route nu";
    });
}
);
//Route goi controller
Route::get('callcontroller','App\Http\Controllers\Mycontroller@getHello');
Route::get('callcontroller/{name}','App\Http\Controllers\Mycontroller@laguage');
Route::get('testview','App\Http\Controllers\Mycontroller@testview');
Route::get('user/{nameroute}','App\Http\Controllers\Mycontroller@getname');
Route::get('myrequest','App\Http\Controllers\Mycontroller@getURL');
Route::get('getform','App\Http\Controllers\Mycontroller@getForm');
Route::post('postform','App\Http\Controllers\Mycontroller@postForm');

Route::get('tb_loaisanpham', function (){
    Schema::create('loaisanpham', function($table){
        $table  ->increments('id');
        $table->string('ten', 200);
        $table->string('nsx');

        //
        //
    });
    echo 'Đã tạo bảng loại sản phẩm';

});
Route::get('testtemplate', function(){
    return view('admin.nganh.testtemplate');
});

//ROUTE DANH CHO ADMIN
Route::group (['prefix' => 'admin','middleware'=>'adminLogin' ], function(){
    Route::group (['prefix' => 'nganh'], function(){
        Route::get ('danhsach', 'App\Http\controllers\NganhController@getDanhSach');
        Route::get ('them', 'App\Http\controllers\NganhController@getThem');
        Route::post ('them', 'App\Http\controllers\NganhController@postThem');
        Route::get ('xoa/{ID}','App\Http\controllers\NganhController@getXoa');
        Route::get ('sua/{ID}','App\Http\controllers\NganhController@getSua');
        Route::post ('sua/{ID}', 'App\Http\controllers\NganhController@postSua');
    });

    Route::group (['prefix' => 'sinhvien','middleware'=>'adminLogin' ], function(){
        Route::get ('danhsach', 'App\Http\controllers\SinhVienController@getDanhSach');
        Route::get ('them', 'App\Http\controllers\SinhVienController@getThem');
        Route::post ('them', 'App\Http\controllers\SinhVienController@postThem');
        Route::get ('xoa/{ID}','App\Http\controllers\SinhVienController@getXoa');
        Route::get ('sua/{ID}','App\Http\controllers\SinhVienController@getSua');
        Route::post ('sua/{ID}', 'App\Http\controllers\SinhVienController@postSua');
    });

});
Route::get('admin/layouts/dangnhap','App\Http\Controllers\UsersController@getDangNhapAdmin');

Route::post('admin/layouts/dangnhap','App\Http\Controllers\UsersController@postDangNhapAdmin');

Route::get('admin/layouts/dangxuat','App\Http\Controllers\UsersController@getDangXuatAdmin');


