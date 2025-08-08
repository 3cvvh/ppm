<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class loginController extends Controller
{
    public function login(){
    return view('login',[
        'judul' => 'login|page'
    ]);
}
public function store(Request $request){
$credent = $request->validate([
    'username' => 'required',
    'password' => ['required','min:5']
]);
if(Auth::attempt($credent)){
    $request->session()->regenerate();
    if(Auth::getUser()->role_id == 1){
    return redirect()->intended('/dashboard/pelapor')->with('success','berhasil login');
    }elseif(Auth::getUser()->role_id == 2){
        return redirect()->intended('/dashboard/admin');
    }elseif(Auth::getUser()->role_id == 3){
        return redirect()->intended('/dashboard/petugas');
    }
}
return back()->with('loginError','username atau password salah');
}
public function logout(Request $request){
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
}
}
