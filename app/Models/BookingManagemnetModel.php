<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingManagemnetModel extends Model
{

    protected $table = 'fuud_booking_management' ;
    protected $primayKey = 'id' ;
    protected $fillable =  ['guest_name' ,'guest_phone' , 'guest_email' ,'no_of_guests' ,'rest_id' , 'time_slot' ,'table_id' ,'total_price',
    'added_by' , 'deleted' 
    
    ] ;
    use HasFactory;
}