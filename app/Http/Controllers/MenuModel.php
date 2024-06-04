<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MenuModel extends Controller
{
    
    protected $table = 'fuud_restaurant_users' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['file_type' , 'restroid' ,'imgfile' ,'pdffile'
    ] ;
}
