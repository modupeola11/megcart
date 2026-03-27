<?php

namespace App\Http\Controllers;

use App\Models\User;


class AuthController extends Controller{
    
    public function showLoginForm(){
        return redirect('/user/login');
    }
}
