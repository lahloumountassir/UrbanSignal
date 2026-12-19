<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController {
 public function loginForm(){return view('auth.login');}
 public function registerForm(){return view('auth.register');}
 public function register(Request $r){
  $data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150|unique:users,email','password'=>'required|string|min:8|max:72|confirmed']);
  Auth::login(User::create($data));$r->session()->regenerate();return redirect()->route('dashboard');
 }
 public function login(Request $r){
  $data=$r->validate(['email'=>'required|email','password'=>'required|string|max:72']);
  if(!Auth::attempt($data)) return back()->withErrors(['email'=>'Identifiants incorrects.'])->onlyInput('email');
  $r->session()->regenerate();return redirect()->intended(route('dashboard'));
 }
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
