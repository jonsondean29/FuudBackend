<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationUserModel extends Model
{

    protected $table = 'fuud_registered_users' ;
    protected  $primaryKey = 'reg_user_id' ;
    protected  $fillable = ['reg_user_fname' ,'reg_user_lname' , 'reg_user_email' ,'reg_user_phone' ,'no_of_guests' , 'rest_id' , 'added_by' ,
                'deleted' ,'is_reg' , 'is_end_user' ,'device_token']  ;
    use HasFactory;
}