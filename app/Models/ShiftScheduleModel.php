<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftScheduleModel extends Model
{
    protected $table = 'restaurant_shift_schedule' ;
    protected $primaryKey = 'id' ;
    protected $fillable = ['restaurant_id','shift_name' ,'added_by','deleted'] ;
    use HasFactory;

    public function timing()
    {
        return $this->belongsTo(ShiftTimingModel::class);
    }
}