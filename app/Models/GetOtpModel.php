<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GetOtpModel extends Model
{
    protected $table = 'fuud_cust_otp' ;
    protected $primaryKey = 'otp_id' ;
    protected $fillable = ['cust_id','cust_otp_no' ,'cust_otp_expiration_time' , 'cust_is_otp_verified' ,'deleted'] ;
    use HasFactory;
}