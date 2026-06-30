<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // public function getUser(){
    //     // return "Hello World";
    //     return view('user');
    // }

    // public function getuserName(){
    //     return "Rohit Maurya here";
    // }

    // //dynamic route
    // public function username($name){
    //     return "new user name is ".$name;
    // }

    // public function adminlogin(){{
    //     return view('admin.login');
    // }}


    public function users(){
        $users = DB::table('users')->get();
        return view('users');
        // return DB::select('select * from users');
    }

    public function userHome(){
        $name = "rohit";
        $user = ['goku', 'vegeta', 'gohan'];
        return view('home',['name' => $name,'users' => $user]);
    }

    public function userAbout($name){
        return view('about', ['user' => $name]);
    }
    public function userProfile(){
        return view('profile');
    }
    public function addUser(){
        return view('adduser');
    }
}


