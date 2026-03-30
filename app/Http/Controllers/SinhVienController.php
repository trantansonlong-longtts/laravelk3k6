<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Nganh;
use App\Models\Sinhvien;


class SinhVienController extends Controller
{
    public function getDanhSach(){
        $sinhvien = SinhVien::All(); //select * from nganh; thực thi
        return view('admin.sinhvien.danhsach', ['sinhvien' => $sinhvien]);
    }

    //new

    public function getThem(){
        $nganh = Nganh::all();
        return view('admin.sinhvien.them', ['nganh' => $nganh]);
    }
    public function postThem(Request $request)
    {
        $validationData = $request -> validate(
        //mảng kiểm tra lỗi
        [
                'masv' => 'required|max:10|unique:sinhvien,MASV', // unique:tên_bảng,tên_cột
                'hotensv' => 'required|min:3|max:50',
                'gioitinh' => 'required|max:5', // Giả sử 'Nam' hoặc 'Nữ'
                'ngaysinh' => 'required|date',
                'id_nganh' => 'required|exists:nganh,ID', // exists:tên_bảng_cha,tên_cột_ID

        ],
        //mảng thông báo lỗi
        [
                'masv.required' => 'Bạn chưa nhập Mã Sinh Viên.',
                'masv.max' => 'Mã Sinh Viên tối đa 10 ký tự.',
                'masv.unique' => 'Mã Sinh Viên này đã tồn tại.',

                'hotensv.required' => 'Bạn chưa nhập Họ Tên.',
                'hotensv.min' => 'Họ Tên phải từ 3 đến 50 ký tự.',
                'hotensv.max' => 'Họ Tên phải từ 3 đến 50 ký tự.',

                'gioitinh.required' => 'Bạn chưa chọn Giới Tính.',
                'ngaysinh.required' => 'Bạn chưa nhập Ngày Sinh.',
                'ngaysinh.date' => 'Ngày Sinh không đúng định dạng.',

                'id_nganh.required' => 'Bạn chưa chọn Ngành học.',
                'id_nganh.exists' => 'Ngành học không tồn tại.',   
        ]
        );

        //xử lý thêm vào database
        $sinhvien = new Sinhvien;
        $sinhvien->MASV = $request->masv;
        $sinhvien->HOTENSV = $request->hotensv;
        $sinhvien->GIOITINH = $request->gioitinh;
        $sinhvien->NGAYSINH = $request->ngaysinh;
        $sinhvien->ID_NGANH = $request->id_nganh;

        $sinhvien->save();//tương ứng với lệnh insert into NGANH value.....
        return redirect('admin/sinhvien/them') -> with('thongbao','Thêm thành công'); //gọi Route get: với đường dẫn 'admin/sinhvien/them'
        //with: tạo session tên: thông báo có value: Thêm thành công
    }

    public function getXoa($ID){
        try {
            $sinhvien = Sinhvien::where('ID', $ID)->delete(); // DELETE FROM sinhvien WHERE ID = $ID
            return redirect('admin/sinhvien/danhsach')->with('thongbao', 'Xóa sinh viên thành công');
        } catch (\Exception $e) {
            // Bắt lỗi nếu có (ví dụ: lỗi CSDL)
            return redirect('admin/sinhvien/danhsach')->with('thongbao', 'Xóa không thành công. Lỗi: ' . $e->getMessage());
        }
    }
    public function getSua($ID){
        $sinhvien = SinhVien::find($ID); // SELECT * FROM sinhvien WHERE ID=$ID
        $nganh = Nganh::all(); // Lấy danh sách ngành để cho phép thay đổi

        if (!$sinhvien) {
            return redirect('admin/sinhvien/danhsach')->with('thongbao', 'Không tìm thấy sinh viên này');
        }

        return view('admin.sinhvien.sua', ['sinhvien' => $sinhvien, 'nganh' => $nganh]);
    }

    public function postSua(Request $request, $ID){
        // Lấy sinh viên để đảm bảo nó tồn tại
        $sinhvien = Sinhvien::find($ID);
        if (!$sinhvien) {
            return redirect('admin/sinhvien/danhsach')->with('thongbao', 'Không tìm thấy sinh viên này');
        }

        // Validate
        $validationData = $request->validate(
            [
                // Giống NganhController, chúng ta giả định MASV không được sửa
                // Nếu bạn muốn cho phép sửa MASV, bạn cần validate unique phức tạp hơn:
                // 'masv' => ['required', 'max:10', Rule::unique('sinhvien', 'MASV')->ignore($ID)],

                'hotensv' => 'required|min:3|max:50',
                'gioitinh' => 'required|max:5',
                'ngaysinh' => 'required|date',
                'id_nganh' => 'required|exists:nganh,ID',
            ],
            [
                'hotensv.required' => 'Bạn chưa nhập Họ Tên.',
                'hotensv.min' => 'Họ Tên phải từ 3 đến 50 ký tự.',
                'hotensv.max' => 'Họ Tên phải từ 3 đến 50 ký tự.',

                'gioitinh.required' => 'Bạn chưa chọn Giới Tính.',
                'ngaysinh.required' => 'Bạn chưa nhập Ngày Sinh.',
                'ngaysinh.date' => 'Ngày Sinh không đúng định dạng.',

                'id_nganh.required' => 'Bạn chưa chọn Ngành học.',
                'id_nganh.exists' => 'Ngành học không tồn tại.',
            ]
        );

        // Cập nhật các trường (trừ MASV, theo logic của NganhController)
        $updateData = [
            'HOTENSV' => $request->hotensv,
            'GIOITINH' => $request->gioitinh,
            'NGAYSINH' => $request->ngaysinh,
            'ID_NGANH' => $request->id_nganh
        ];

        Sinhvien::where('ID', $ID)->update($updateData);

        return redirect('admin/sinhvien/danhsach')->with('thongbao', 'Sửa thông tin sinh viên thành công');

    }
}
