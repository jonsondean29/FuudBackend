<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TableManagementModel extends Model
{

    protected $table = "restaurant_tables";
    protected $primaryKey = "id" ;
    protected $fillable = ['table_unique_id' ,'rest_id' ,'table_no' ,'min_cover' , 'max_cover' ,'online_status' ,'table_area' ,  'added_by' , 'deleted'
    ] ;


    use HasFactory;
}