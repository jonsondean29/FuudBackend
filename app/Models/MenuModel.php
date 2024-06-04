<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    protected $table = 'restaurantmenu' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['file_type' , 'restroid' ,'imgfile' ,'pdffile' ,'createdon'
    ] ;
    use HasFactory;
}
