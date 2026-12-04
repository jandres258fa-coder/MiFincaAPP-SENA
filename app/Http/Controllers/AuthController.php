<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AuthController extends Controller {
 public function showLogin(){ return Inertia::render('Auth/Login'); }
 public function showRegister(){ return Inertia::render('Auth/Register'); }
 public function login(Request $request){
  $data=$request->validate(['email'=>['required','email'],'password'=>['required','string']]);
  if(!Auth::attempt($data,$request->boolean('remember'))) throw ValidationException::withMessages(['email'=>'Correo o contraseña incorrectos.']);
  $request->session()->regenerate();
  return redirect()->intended(route('dashboard'));
 }
 public function register(Request $request){
  $data=$request->validate(['name'=>['required','string','max:120'],'email'=>['required','email','max:180','unique:users,email'],'password'=>['required','string','min:8','confirmed']]);
  $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
  Auth::login($user); $request->session()->regenerate();
  return redirect()->route('dashboard');
 }
 public function logout(Request $request){ Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login'); }
}
