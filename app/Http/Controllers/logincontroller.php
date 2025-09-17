<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class logincontroller extends Controller
{

    public function index(){
        return view('login.index',[
            'tittle' => 'login',
            'active' => 'login'
        ]);
    }
    
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required'
        ]);
        dd('yessir');
    
    }
}