<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TinTuc;
use App\Models\TheLoai;
use App\Models\LoaiTin;

class TinTucController extends Controller
{
    public function getDanhSach()
    {
        $tintuc = TinTuc::all();
        return view('admin.tintuc.danhsach', ['tintuc' => $tintuc]);
    }

    public function getThem()
    {
        $theloai = TheLoai::all();
        $loaitin = LoaiTin::where('idTheLoai', 1)->get();
        return view('admin.tintuc.them', ['theloai' => $theloai, 'loaitin' => $loaitin]);
    }

    public function postThem(Request $request)
    {
        $request->validate([
            'TieuDe' => 'required|min:3|max:100',
        ], [
            'TieuDe.required' => 'Bạn chưa nhập tên tiêu đề',
            'TieuDe.min' => 'Tên tiêu đề phải có độ dài từ 3 đến 100 ký tự',
            'TieuDe.max' => 'Tên tiêu đề phải có độ dài từ 3 đến 100 ký tự',
        ]);

        $tintuc = new TinTuc;
        $tintuc->TieuDe = $request->TieuDe;
        $tintuc->TieuDeKhongDau = changeTitle($request->TieuDe);
        $tintuc->idLoaiTin = $request->LoaiTin;
        $tintuc->TomTat = $request->TomTat;
        $tintuc->NoiDung = $request->NoiDung;
        $tintuc->NoiBat = $request->NoiBat;

        if ($request->file('Hinh')) {
            $file = $request->file('Hinh');
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('upload/tintuc'), $fileName);
            $tintuc->Hinh = $fileName;
        }

        $tintuc->save();
        return redirect('admin/tintuc/them')->with('thongbao', 'Thêm thành công');
    }

    public function getSua($id)
    {
        $theloai = TheLoai::all();
        $tintuc = TinTuc::find($id);
        $idLoaiTin = $tintuc->idLoaiTin;
        $loaiTinHienTai = LoaiTin::find($idLoaiTin);
        $idTheLoai = $loaiTinHienTai->idTheLoai;
        $loaitin = LoaiTin::where('idTheLoai', $idTheLoai)->get();

        return view('admin.tintuc.sua', [
            'theloai' => $theloai,
            'loaitin' => $loaitin,
            'loaiTinHienTai' => $loaiTinHienTai,
            'idTheLoai' => $idTheLoai,
            'idLoaiTin' => $idLoaiTin,
            'tintuc' => $tintuc
        ]);
    }

    public function postSua(Request $request, $id)
    {
        $request->validate([
            'TieuDe' => 'required|min:3|max:100',
        ], [
            'TieuDe.required' => 'Bạn chưa nhập tên tiêu đề',
            'TieuDe.min' => 'Tên tiêu đề phải có độ dài từ 3 đến 100 ký tự',
            'TieuDe.max' => 'Tên tiêu đề phải có độ dài từ 3 đến 100 ký tự',
        ]);

        $tintuc = TinTuc::find($id);
        $tintuc->TieuDe = $request->TieuDe;
        $tintuc->TieuDeKhongDau = changeTitle($request->TieuDe);
        $tintuc->idLoaiTin = $request->LoaiTin;
        $tintuc->TomTat = $request->TomTat;
        $tintuc->NoiDung = $request->NoiDung;
        $tintuc->NoiBat = $request->NoiBat;

        if ($request->file('Hinh')) {
            $file = $request->file('Hinh');
            $fileName = time() . '.' . $file->extension();
            $file->move(public_path('upload/tintuc'), $fileName);
            $tintuc->Hinh = $fileName;
        }

        $tintuc->save();
        return redirect('admin/tintuc/sua/' . $id)->with('thongbao', 'Sửa thành công');
    }

    public function getXoa($id)
    {
        $tinTuc = TinTuc::find($id);
        $tinTuc->delete();
        return redirect('admin/tintuc/danhsach')->with('thongbao', 'Bạn đã xoá thành công');
    }
}