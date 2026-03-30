<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nganh extends Model
{
    protected $table = 'nganh';
    protected $primaryKey = 'ID';
    public $timestamps=false;
    //$timestamps=false áp dụng với bảng không có thuộc tính created_at và updated_at
    //hoặc không muốn sử dụng các thuộc tính trên
    public function sinhvien(){
        return $this -> hasMany('App\Models\sinhvien','ID_NGANH','ID');
    }
}
