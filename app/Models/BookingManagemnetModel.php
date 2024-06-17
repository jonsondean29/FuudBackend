<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingManagemnetModel extends Model
{

    protected $table = 'fuud_booking_management' ;
    protected $primayKey = 'id' ;
    protected $fillable =  [ 'user_id' ,'booking_unique_id' ,'time_slot' ,'table_id' , 'bussiness_hour_day' ,'bussiness_hour_time'  ,'total_price',
    'added_by' , 'deleted'  ,'booked_date' ,'country','state','city' ,'country_id'
    
    ] ;
    use HasFactory;
}