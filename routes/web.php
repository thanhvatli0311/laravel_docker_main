<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TheloaiController;
use App\Http\Controllers\LoaiTinController;
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AjaxController;

//Welcome
Route::get('/', function () {
    return view('welcome');
});
Route::get('/teacher', function () {
 return "This is a teacher.";
});
Route::get('FullName/{name}', function ($name) {
 echo "My name is: " , $name;
});
Route::get('DayNow/{day}', function ($day) {
 echo "Day now is: " , $day;
})->where(['day'=>'[0-9]+']);
//Định danh
Route::get ('Route1', ['as'=>'MyRoute', function()
{
 echo "This is Route1";
}]);
Route::get ('Route2', function() {
 echo "This is Route2";
})->name("MyRoute2");
//Callname
Route::get('CallName', function(){
 return redirect()->route('MyRoute2');
});
// Group
Route::group(['prefix'=>'MyGroup'], function (){
 Route::get('User1', function() {
 return "User1";
 });
 Route::get('User2', function() {
 return "User2";
 });
 Route::get('User3', function() {
 return "User3";
 });
});
Route::get('CallController', [MyController::class,
'GoodMorning']);
Route::get('getParam/{param1}', [MyController::class,
'GetParam']);
//Get URL
Route::get('myRequest', [MyController::class,
'GetURL']);
//post Form
Route::get('getForm', function() {
 return view('postForm');
});
//post Form
Route::post('postForm', [MyController::class,
'postForm'])
->name("postForm");
//Cookie
Route::get('setCookie', [MyController::class,
'setCookie']);
Route::get('getCookie', [MyController::class,
'getCookie']);
//Upload File
Route::get('getFile', function() {
 return view('getFile');
});
Route::post('uploadFile', [MyController::class,
'uploadFile'])
->name("uploadFile");
//JSON
Route::get('getJSON', [MyController::class,
'getJSON']);
//View
Route::get('getTime/{time}', [MyController::class,
'getTime']);
//Tempalate Blade
Route::get('templateBlade', function() {
 return view('page.homepage');
});
//Query Builder
Route::get('queryBuilder', function() {
 $data = DB::table("users")->get();
 echo "<pre>";
 var_dump($data);
});
//Query Builder
Route::get('queryBuilder', function() {
 $data = DB::table("users")->get();
 foreach($data as $row) {
 foreach($row as $key => $value) {
 echo $key.":".$value.'<br>';
 }
 echo "<hr>";
 }
});
//Query Builder
Route::get('queryBuilderUpdate', function() {
 $data = DB::table("users")
 ->where('id', 2)
 ->update(['name'=>'Le Van F',
'email'=>'levanf@gmail.com']);
 echo "updated";
});
//Model
Route::get('model/save', function() {
 $user = new App\Models\User();
 $user->name = "NguyenVanTam";
 $user->email = "tam@gmail.com";
 $user->password="12345678";
 $user->save();
 echo "saved";
 }
);
Route::get('model/query', function() {
 $user = App\Models\User::find(3);
 echo "<pre>";
 print_r($user);
 }
);
Route::get('model/sanpham/save', function() {
 $sanpham = new App\Models\Sanpham();
 $sanpham->ten="Iphone 11";
 $sanpham->soluong=100;
 $sanpham->save();
 echo "saved";
 }
);
Route::get('model/sanpham/save/{ten}', function($ten)
{
 $sanpham = new App\Models\Sanpham();
 $sanpham->ten = $ten;
 $sanpham->soluong=100;
 $sanpham->save();
 echo "saved ". $ten;
 }
);
Route::get('model/sanpham/all', function() {
 $sanpham =
App\Models\Sanpham::all()->toArray();
 echo "<pre>";
 print_r($sanpham);
 }
);
Route::get('taocot', function() {
 Schema::table('sanpham', function($table){

$table->integer('id_loaisanpham')->unsigned();
 });
 }
);
Route::get('lienket', function() {
 $data =
App\Models\Sanpham::find(1)->loaisanpham->toArray();
 echo "<pre>";
 print_r($data);
 }
);
Route::get('lienketloaisanpham', function() {
 $data =
App\Models\LoaiSanPham::find(1)->sanpham->toArray();
 echo "<pre>";
 print_r($data);
 }
);
//Middleware
Route::get("diem", function() {
 echo "Bạn đã có điểm";
})->middleware('MyMiddle');
Route::get("loi", function() {
 echo "Bạn chưa có điểm";
})->name("loi");

Route::get("diem", function() {
 echo "Bạn đã có điểm";
})->middleware('MyMiddle')->name("diem");
Route::get("nhapdiem", function() {
 return view("nhapdiem");
})->name("nhapdiem");
Route::get("loi", function() {
 echo "Bạn chưa có điểm";
})->name("loi");

//Authenticate
Route::get("logout", [AuthController::class, 'logout']);
Route::get("dangnhap", function() {
 return view("dangnhap");
});
Route::post('login', [AuthController::class, 'login'])
->name("login");

Route::get("thu", function() {
 $theloai = App\Models\TheLoai::find(1);
 foreach ($theloai->tintuc as $tintuc) {
 echo $tintuc->TieuDe."<br>";
 }
});
Route::get("thu", function() {
 return view('admin.theloai.danhsach');
});
//Authenticate
Route::get("logout", [AuthController ::class, 'logout']);
Route::get("dangnhap", function() {
 return view("admin.login");
});
Route::post('login', [AuthController ::class, 'login'])
->name("login");
// Route nhóm cho admin
Route::group(['prefix' => 'admin'], function () {
    // Thể loại
    Route::group(['prefix' => 'theloai'], function () {
        Route::get('danhsach', [TheloaiController::class, 'getDanhSach']);
        Route::get('sua/{id}', [TheloaiController::class, 'getSua']);
        Route::post('sua/{id}', [TheloaiController::class, 'postSua']);
        Route::get('them', [TheloaiController::class, 'getThem']);
        Route::post('them', [TheloaiController::class, 'postThem']);
        Route::get('xoa/{id}', [TheloaiController::class, 'getXoa']);
    });

    // Loại tin
    Route::group(['prefix' => 'loaitin'], function () {
        Route::get('danhsach', [LoaiTinController::class, 'getDanhSach']);
        Route::get('sua/{id}', [LoaiTinController::class, 'getSua']);
        Route::post('sua/{id}', [LoaiTinController::class, 'postSua']);
        Route::get('them', [LoaiTinController::class, 'getThem']);
        Route::post('them', [LoaiTinController::class, 'postThem']);
        Route::get('xoa/{id}', [LoaiTinController::class, 'getXoa']);
    });

    // Tin tức
    Route::group(['prefix' => 'tintuc'], function () {
        Route::get('danhsach', [TinTucController::class, 'getDanhSach']);
        Route::get('sua/{id}', [TinTucController::class, 'getSua']);
        Route::post('sua/{id}', [TinTucController::class, 'postSua']);
        Route::get('them', [TinTucController::class, 'getThem']);
        Route::post('them', [TinTucController::class, 'postThem']);
        Route::get('xoa/{id}', [TinTucController::class, 'getXoa']);
    });

    // Slide
    Route::group(['prefix' => 'slide'], function () {
        Route::get('danhsach', [SlideController::class, 'getDanhSach']);
        Route::get('sua/{id}', [SlideController::class, 'getSua']);
        Route::post('sua/{id}', [SlideController::class, 'postSua']);
        Route::get('them', [SlideController::class, 'getThem']);
        Route::post('them', [SlideController::class, 'postThem']);
        Route::get('xoa/{id}', [SlideController::class, 'getXoa']);
    });

    // User
    Route::group(['prefix' => 'user'], function () {
        Route::get('danhsach', [UserController::class, 'getDanhSach']);
        Route::get('sua/{id}', [UserController::class, 'getSua']);
        Route::post('sua/{id}', [UserController::class, 'postSua']);
        Route::get('them', [UserController::class, 'getThem']);
        Route::post('them', [UserController::class, 'postThem']);
        Route::get('xoa/{id}', [UserController::class, 'getXoa']);
    });

    // Ajax
    Route::group(['prefix' => 'ajax'], function () {
        Route::get('loaitin/{idTheLoai}', [AjaxController::class, 'getLoaiTin']);
    });
});
Route::get("dangnhap", function () {
 return view("admin.login");
});
