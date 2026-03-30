<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinhVien extends Model
{
    protected $table = 'sinhvien';
    public $timestamps=false;
    public function Nganh(){
        return $this -> belongsTo('App\Models\Nganh','ID_NGANH','ID');
    }
}
