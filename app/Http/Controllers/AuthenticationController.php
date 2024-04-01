<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    public function auth_login_page(){
        return view('Authentication.customer_login');
    }
}