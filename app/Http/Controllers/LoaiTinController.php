<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoaiTin;
use App\Models\TheLoai;

class LoaiTinController extends Controller
{
public function getDanhSach() {
 $loaiTin = LoaiTin::all();
 $theLoai = TheLoai::all();
 return view('admin.loaitin.danhsach', ['loaiTin'=>$loaiTin, 'theLoai'=>$theLoai]);
 }
  public function getThem() {
 $theLoai = TheLoai::all();
 return view('admin.loaitin.them' ,['theLoai'=>$theLoai]);
 }
 public function postThem(Request $request) {
 $request->validate([
 'Ten' => 'required|min:3|max:100' ,
 'TheLoai' => 'required'
 ],
 [
 'Ten.required' => 'Bạn chưa nhập tên loại tin',
 'Ten.min' => 'Tên loại tin phải có độ dài từ 3 đến 100 ký tự',
 'Ten.max' => 'Tên loại tin phải có độ dài từ 3 đến 100 ký tự',
 'TheLoai.required' => 'Bạn chưa chọn thể loại',
 ]
 );
 $loaitin = new LoaiTin;
 $loaitin->Ten = $request->Ten;
 $loaitin->TenKhongDau = changeTitle($request->Ten);
 $loaitin->idTheLoai = $request->TheLoai;
 $loaitin->save();
 return redirect('admin/loaitin/them' )->with('thongbao', 'Thêm thành công' );
 }
  public function getSua($id) {
 $loaitin = LoaiTin::find($id);
 $theLoai = TheLoai::all();
 return view('admin.loaitin.sua' , ['loaitin' => $loaitin, 'theLoai'=>$theLoai]);
 }
 public function postSua( Request $request, $id) {
 $request->validate([
 'Ten' => 'required|min:3|max:100' ,
 'TheLoai' => 'required'
 ],
 [
 'Ten.required' => 'Bạn chưa nhập tên loại tin',
 'Ten.min' => 'Tên loại tin phải có độ dài từ 3 đến 100 ký tự',
 'Ten.max' => 'Tên loại tin phải có độ dài từ 3 đến 100 ký tự',
 'TheLoai.required' => 'Bạn chưa chọn thể loại',
 ]
 );
 $loaitin = LoaiTin::find($id);
 $loaitin->Ten = $request->Ten;
 $loaitin->TenKhongDau = changeTitle($request->Ten);
 $loaitin->idTheLoai = $request->TheLoai;
 $loaitin->save();
 return redirect('admin/loaitin/sua/' .$id)->with('thongbao', 'Sửa thành công');
 }
  public function getXoa($id) {
 $theLoai = LoaiTin::find($id);
 $theLoai->delete();
 return redirect('admin/loaitin/danhsach')->with('thongbao', 'Bạn đã xoá thành công');
 }
}
