<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nganh;
use App\Models\Sinhvien;
class NganhController extends Controller
{
    public function getDanhSach(){
        $nganh = Nganh::All(); //select * from nganh; thực thi
        return view('admin.nganh.danhsach', ['nganh' => $nganh]);
    }

    public function getThem(){
        return view('admin.nganh.them');
    }
    public function postThem(Request $request)
    {
        $validationData = $request -> validate(
        //mảng kiểm tra lỗi
        [
            'manganh' => 'required|min:3|max:20|unique:nganh',
            'tennganh' => 'required|min:3|max:100',

        ],
        //mảng thông báo lỗi
        [
            'manganh.required' => 'Bạn chưa nhập mã ngành',
            'manganh.min' => 'Mã ngành nhập từ 3 đến 20 ký tự',
            'manganh.max' => 'Mã ngành nhập từ 3 đến 20 ký tự',
            'manganh.unique' => 'Mã ngành này đã tồn tại trong database',
            'tennganh.required' => 'Bạn chưa nhập tên ngành',
            'tennganh.min' => 'Tên ngành nhập từ 3 đến 100 ký tự',
            'tennganh.max' => 'Tên ngành nhập từ 3 đến 100 ký tự',
        ]
        );

        //xử lý thêm vào database
        $nganh = new Nganh;
        $nganh->MANGANH = $request->manganh;
        $nganh->TEN = $request->tennganh;

        $nganh->save();//tương ứng với lệnh insert into NGANH value.....
        return redirect('admin/nganh/them') -> with('thongbao','Thêm thành công'); //gọi Route get: với đường dẫn 'admin/nganh/them'
        //with: tạo session tên: thông báo có value: Thêm thành công
    }

    public function getXoa($ID){
        $idnganh = Nganh::where('ID', $ID) -> value('ID');
        //Nganh::where('ID', $ID) tương đương SELECT * FROM nganh where ID = $ID
        //
        $svnganh = Sinhvien ::where('ID_NGANH', $idnganh) -> get('ID_NGANH');
        $slsv = count($svnganh); //đếm xem có bao nhiêu SV đang xóa
        if ($slsv <=0) { //không có SV theo học ngành này
            $nganh = Nganh::where('ID', $ID) ->delete();// DELETE FROM NGANH WHERE ID = $ID
            return redirect('admin/nganh/danhsach')->with('thongbao','Xóa thành Công');
        } 
        else{
            //có sinh viên đang học
            return redirect('admin/nganh/danhsach')->with('thongbao','không thể xóa ngành có mã: ' .$ID. ' ,vì đang còn SV theo học');
        }
    }
    public function getSua($ID){
        $nganh = Nganh::find($ID); //find: chỉ tìm theo ID ==> SELECT * FROM nganh WHERE ID=$ID
        return view('admin.nganh.sua', ['nganh' => $nganh]);
    }

    public function postSua(Request $request, $ID){
        $validationData = $request -> validate(
        //mảng kiểm tra lỗi
        [
            'tennganh' => 'required|min:3|max:50',
        ],
        //thông báo lỗi
        [
            'tennganh.required' => 'Bạn chưa nhập tên ngành',
            'tennganh.min' => 'Tên ngành nhập từ 3 đến 50 ký tự',
            'tennganh.max' => 'Tên ngành nhập từ 3 đến 50 ký tự',
        ]
        );
        $nganh = Nganh::where('ID', $ID) -> UPDATE(['TEN' => $request->tennganh]);
        return redirect('admin/nganh/danhsach')->with('thongbao', 'Sửa Thành Công');

    }
    
}
