<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Mycontroller extends Controller
{
    public function getHello(){
        echo 'Hello World';
    }
    public function laguage($name){
        echo "programming Language: ", $name;
    }
    public function testview(){
        return view('testview');
    }
    public function getname($name){
        return view('view_paramater',['name' => $name]);
    }
    public function getURL(Request $request){
        
        //if($request -> is ('*admin*')){
        //    echo "Trong URL có chuỗi admin";
        //}
        //else
        //    echo "Trong URL không có chuỗi admin";
        //}
        if ($request ->isMethod('Get')) {
                echo "Ban dang goi bang phuong thuc Get";
            }
            else
                echo "Ban dang goi bang phuong thuc Post";
            
        }

    public function getForm(){
        return view('getform');
    }

    public function postForm(Request $request){
        echo 'Chao ban '. $request -> name;
        echo "<br>";
        echo 'Token đã gửi kèm theo: '. $request -> _token;
    }

    
}

    
