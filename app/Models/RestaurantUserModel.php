<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantUserModel extends Model
{

    protected $table = 'fuud_restaurant_users' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['user_first_name' ,'user_last_name' ,'user_phone' ,'user_email' ,'user_rest_mapping' ,'user_type' , 'parent_id' , 'user_password' 
    ,'user_rest_name' , 'user_bio' ,'user_profile_pic'
    ] ;
    use HasFactory;
}