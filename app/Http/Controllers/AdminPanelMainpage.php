<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPanelMainpage extends Controller
{
    public function admiPanelMainPage(){
        return view('index') ;
    }
}