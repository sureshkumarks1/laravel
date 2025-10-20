<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function index() {
        // $users = User::where('user_id',1)->first();
        // $users = User::active()->get();
        // return $users;
        // return "welcome";
        return view('welcome'); // or your own view
    }
    public function login(){
        return view('user.login');
    }
    public function register(){
        return view('user.register');
    }
    public function create(){
        return view('user.create');
    }
    // public function save(){
    //     $user = new User();
    //     $user->name = request('name');
    //     $user->email = request('email');
    //     $user->dob = request('dob');
    //     $user->status = request('status');
    //     $result = $user->save();
    //     return $result;
    // }
}
