<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\TheLoai;
class TheLoaiController extends Controller
{
 public function getDanhSach() {
 $theloai = TheLoai::all();
 return view('admin.theloai.danhsach', ['theloai'=>$theloai]);
 }
 public function getThem() {
 return view('admin.theloai.them');
 }
 public function getSua($id) {
 $theLoai = TheLoai::find($id);
 return view('admin.theloai.sua', ['theLoai' => $theLoai]);
 }
 public function postSua( Request $request, $id) {
 $request->validate([
 'Ten' => 'required|min:3|max:100',
 ],
 [
 'Ten.required' => 'Bạn chưa nhập tên thể loại',
 'Ten.min' => 'Tên thể loại phải có độ dài từ 3 đến 100 ký tự',
 'Ten.max' => 'Tên thể loại phải có độ dài từ 3 đến 100 ký tự',
 ]
 );
 $theloai = TheLoai::find($id);
 $theloai->Ten = $request->Ten;
 $theloai->TenKhongDau = changeTitle($request->Ten);
 $theloai->save();
 return redirect('admin/theloai/sua/'.$id)->with('thongbao', 'Sửa thành công');
 }
 public function postThem(Request $request) {
 $request->validate([
 'Ten' => 'required|min:3|max:100',
 ],
 [
 'Ten.required' => 'Bạn chưa nhập tên thể loại',
 'Ten.min' => 'Tên thể loại phải có độ dài từ 3 đến 100 ký tự',
 'Ten.max' => 'Tên thể loại phải có độ dài từ 3 đến 100 ký tự',
 ]
 );
 $theloai = new TheLoai;
 $theloai->Ten = $request->Ten;
 $theloai->TenKhongDau = changeTitle($request->Ten);
 $theloai->save();
 return redirect('admin/theloai/them')->with('thongbao', 'Thêm thành công');
 }
 public function getXoa($id) {
 $theLoai = TheLoai::find($id);
 $theLoai->delete();
 return redirect('admin/theloai/danhsach')->with('thongbao', 'Bạn đã xoá thành công');
 }

}