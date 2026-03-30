<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function getDangNhapAdmin(){
        return view('admin.layouts.dangnhap');
    }
    public function postDangNhapAdmin(Request $request){
        $email = $request -> email;
        $password = $request-> password;

        if(Auth::attempt(['email' => $email, 'password' => $password])){
            return redirect('admin/nganh/danhsach');
        } else{
            return redirect('admin/layouts/dangnhap') ->with('thongbao', 'Đăng nhập không thành công');
        }
    }
    public function getDangXuatAdmin(){
        Auth::logout();
        return redirect('admin/layouts/dangnhap');
    }

}
