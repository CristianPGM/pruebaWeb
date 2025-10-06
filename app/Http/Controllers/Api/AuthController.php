<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function login(Request $r){
        $r->validate(['email'=>'required|email','password'=>'required']);
        if(!Auth::attempt($r->only('email','password'))){
            return response()->json(['message'=>'Credenciales inválidas'],401);
        }
        return response()->json(['user'=>Auth::user()]);
    }
    public function logout(Request $r){
        Auth::logout();
        return response()->json(['message'=>'Sesión cerrada']);
    }
}
