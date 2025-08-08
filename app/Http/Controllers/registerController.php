<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class registerController extends Controller
{
    public function register(){
        return view('register',[
            'judul' => 'register|page'
        ]);
    }
    public function store(Request $request){
        $datavaldi = $request->validate([
            'name' => ['required','max:40'],
            'username' => ['required', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => 'required|min:5',
            'nis' => ['required','integer']
        ]);
        User::create($datavaldi);
        return redirect(route('login'))->with('succes','berhasil membuat akun');
    }
}
