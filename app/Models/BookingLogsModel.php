<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingLogsModel extends Model
{

    protected $table = 'fuud_booking_logs' ;
    protected $primaryKey = 'id' ;
    protected $fillable =  ['rest_id' ,'no_of_guests' ,'book_date' ,'slot_day' , 'total_seats' ,'busy_seats' ,'avail_seats' ,'added_by',
        'updated_by' ,'updated_ip'
    ] ;
    use HasFactory;
}