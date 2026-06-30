<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request){
        $request->session()->put('username', $request->input('username'));
        return redirect('/profile');
        }

    public function logout(Request $request){
        $request->session()->forget('username');
        return redirect('/login'); 
    }
}
