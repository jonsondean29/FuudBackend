<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthenticationCustModel extends Model
{

    protected $table = 'fuud_customer_details' ;
    protected $primaryKey = 'cust_id' ;
    protected $fillable  = ['cust_first_name' ,'cust_last_name' ,'cust_email_id' ,'cust_phone_no' , 'cust_password'  ,'cust_bio' ,
    'cust_profile_pic' , 'cust_state' ,'cust_country' ,'cust_postal' ,'type' ,'deleted','added_by_super' ,'super_admin_id' ,'added_on' ,
    'cust_country_id' , 'cust_city'  ] ;
    use HasFactory;
}