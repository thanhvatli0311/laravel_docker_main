<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MyController extends Controller
{
    // Trả về chuỗi "Good Morning"
    public function GoodMorning() {
        echo "Good Morning";
    }

    // Lấy tham số truyền trên URL
    public function GetParam($param1) {
        echo "Get parameter :" . $param1;
    }

    // Lấy đường dẫn hiện tại từ Request
    public function GetURL(Request $request) {
        return $request->path();
    }

    // Nhận dữ liệu từ Form (POST)
    public function postForm(Request $request) {
        echo $request->HoTen;
    }

    // Đặt cookie với key = "company"
    public function setCookie() {
        $response = new Response();
        $response->withCookie('company', 'VOTC Technology Group', 1);
        return $response;
    }

    // Lấy giá trị cookie "company"
    public function getCookie(Request $request) {
        return $request->cookie('company');
    }

    // Upload file từ form (input name="myFile")
    public function uploadFile(Request $request) {
        $file = $request->file('myFile');
        $fileName = time() . '.' . $file->extension();
        $file->move(public_path('uploads'), $fileName);
    }

    // Trả về dữ liệu JSON
    public function getJSON() {
        $array = [
            'company' => 'VOTC Technology Group',
            'name' => 'Nguyen Van Tam'
        ];
        return response()->json($array);
    }

    // Trả về view getTime.blade.php kèm biến truyền vào
    public function getTime($time) {
        return view('getTime')
            ->with('time', $time)
            ->with('value', 'abc123');
    }
}
