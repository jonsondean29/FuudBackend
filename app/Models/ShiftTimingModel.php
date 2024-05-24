<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftTimingModel extends Model
{
    protected $table = 'restaurant_shift_timing' ;
    protected $primaryKey = 'time_id' ;
    protected $fillable = ['schedule_id'  ,'monday_start_time' ,'monday_end_time' ,'tuesday_start_time' ,'tuesday_end_time'  ,
    'wednesday_start_time' ,'wednesday_end_time' ,'thursday_start_time' ,'thursday_end_time' ,'friday_start_time' ,'friday_end_time' ,'saturday_start_time' ,
    'saturday_end_time' ,'sunday_start_time' ,'sunday_end_time' ,'deleted'
    ] ;
    use HasFactory;


    public function schedule()
    {
        return $this->belongsTo(ShiftScheduleModel::class, 'schedule_id', 'id');
    }
    
    
    
}