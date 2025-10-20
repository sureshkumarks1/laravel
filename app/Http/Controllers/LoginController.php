<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class LoginController
{
    public function login(){
        return view('user.login');
    }
    public function save(){
        $user = new User();
        $user->name = 'JohnSmith';//request('name');
        $user->password = request('password');
        $user->email = request('email');
        $user->dob = date('Y-m-d',strtotime(now()));
        $user->status = rand(1,0);
        $result = $user->save();
        return $result;
    }
    public function doLogin(){
        if(auth()->attempt([
            'email'=> request('email'),
            'password'=>request('password')
        ])){
return redirect()->route('user.login')->with('success', 'Registered successfully!');
        }else{
            return 'Login failed';
        };
    }
}
