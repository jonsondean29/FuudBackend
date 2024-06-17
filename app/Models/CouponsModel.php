<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponsModel extends Model
{

    protected $table= 'coupons' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['type' , 'restroid' ,'code' ,'details','discount' ,'startdate' , 'enddate' ,'createdon' ,'created_by' ,'discounttype' ,'noofusage' ,
    'all_restro_selected' ,'country'
    ] ;
    use HasFactory;
}
