<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminLoginMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()) //nếu đã đăng nhập
        {
            $user=Auth::user(); //lấy thông tin user
            if($user->role == 1) // role = 1: admin
                return $next($request);
            else //role: khác 1 là member -> điều hướng về trang member
                return redirect('admin/layouts/dangnhap');
        }
    else //nếu chưa login -> quay về login
        return redirect('admin/layouts/dangnhap');
    }
}
