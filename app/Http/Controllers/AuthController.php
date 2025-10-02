<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthController extends Controller
{

  public function login( Request $request){
 $username = $request['username'];
 $password = $request['password'];
 if (Auth::attempt(['name'=> $username, 'password'=>$password])){
 return redirect('admin/tintuc/danhsach');
 }else{
 return redirect('dangnhap');
 }
 }
 public function logout(){
 Auth::logout();
 return redirect('dangnhap');
 }
}
