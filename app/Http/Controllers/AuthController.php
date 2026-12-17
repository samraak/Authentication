<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function showRegister()
    {
      return view('auth.register');
    }
   public function register(RegisterRequest $request)
   {
    $validate=$request->validated();
    $user=User::create([
        'name'=>$validate['name'],
        'email'=>$validate['email'],
        'password'=>Hash::make($validate['password']),
    ]    
    );
    Auth::login($user);
    $request->session()->regenerate();
    return redirect()->route('dashboard');
   }
 public function showLogin(){
    return view('auth.login');
 }
 public function dologin(LoginRequest $request)
{
    if (Auth::attempt($request->validated())) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
        return back()->with('error', 'Invalid email or password.');
}
 public function dashboard(){
    return view('dashboard');
 }
 public function logout(Request $request){
    Auth::logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();
    return redirect()->route('login');
 }

}
